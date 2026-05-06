<?php
/**
 * Word Document Parser
 * Reads .docx files and converts them to HTML
 */

require_once 'config.php';

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;

class DocumentParser
{
    private $docPath;
    private $dataPath;

    public function __construct()
    {
        $this->docPath = DOC_PATH;
        $this->dataPath = DATA_PATH;
    }

    /**
     * Get all .docx files from doc directory
     */
    public function getDocumentList()
    {
        $documents = [];

        if (!is_dir($this->docPath)) {
            return $documents;
        }

        $files = scandir($this->docPath);

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            if (in_array($extension, ALLOWED_EXTENSIONS)) {
                $documents[] = [
                    'filename' => $file,
                    'name' => pathinfo($file, PATHINFO_FILENAME),
                    'path' => $this->docPath . '/' . $file,
                    'modified' => filemtime($this->docPath . '/' . $file)
                ];
            }
        }

        // Sort by filename
        usort($documents, function($a, $b) {
            return strcmp($a['filename'], $b['filename']);
        });

        return $documents;
    }

    /**
     * Parse a .docx file and convert to HTML
     */
    public function parseDocument($filename)
    {
        $filePath = $this->docPath . '/' . $filename;

        if (!file_exists($filePath)) {
            throw new Exception("ไม่พบไฟล์: {$filename}");
        }

        // Check cache
        $cacheFile = $this->getCacheFile($filename);
        $sourceModified = filemtime($filePath);

        if (CACHE_ENABLED && file_exists($cacheFile)) {
            $cacheModified = filemtime($cacheFile);

            if ($cacheModified >= $sourceModified) {
                return json_decode(file_get_contents($cacheFile), true);
            }
        }

        // Parse document
        try {
            $phpWord = IOFactory::load($filePath);
            $sections = $phpWord->getSections();

            $content = [
                'filename' => $filename,
                'title' => pathinfo($filename, PATHINFO_FILENAME),
                'sections' => [],
                'parsed_at' => date('Y-m-d H:i:s')
            ];

            foreach ($sections as $sectionIndex => $section) {
                $sectionContent = $this->parseSectionToHTML($section);

                if (!empty($sectionContent)) {
                    $content['sections'][] = [
                        'index' => $sectionIndex,
                        'html' => $sectionContent
                    ];
                }
            }

            // Save to cache
            if (CACHE_ENABLED) {
                file_put_contents($cacheFile, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }

            return $content;

        } catch (Exception $e) {
            throw new Exception("ไม่สามารถอ่านไฟล์ได้: " . $e->getMessage());
        }
    }

    /**
     * Parse section elements to HTML
     */
    private function parseSectionToHTML($section)
    {
        $html = '';
        $elements = $section->getElements();

        foreach ($elements as $element) {
            $elementClass = get_class($element);

            switch ($elementClass) {
                case 'PhpOffice\PhpWord\Element\TextRun':
                    $html .= $this->parseTextRun($element);
                    break;

                case 'PhpOffice\PhpWord\Element\Text':
                    $html .= $this->parseText($element);
                    break;

                case 'PhpOffice\PhpWord\Element\Table':
                    $html .= $this->parseTable($element);
                    break;

                case 'PhpOffice\PhpWord\Element\ListItem':
                    $html .= $this->parseListItem($element);
                    break;

                default:
                    // Handle other elements
                    break;
            }
        }

        return $html;
    }

    /**
     * Parse TextRun element
     */
    private function parseTextRun($textRun)
    {
        $html = '<p>';
        $elements = $textRun->getElements();

        foreach ($elements as $element) {
            if (method_exists($element, 'getText')) {
                $text = htmlspecialchars($element->getText());
                $fontStyle = $element->getFontStyle();

                if ($fontStyle) {
                    if (is_object($fontStyle)) {
                        $isBold = $fontStyle->isBold();
                        $isItalic = $fontStyle->isItalic();
                        $fontSize = $fontStyle->getSize();

                        if ($isBold) {
                            $text = "<strong>{$text}</strong>";
                        }

                        if ($isItalic) {
                            $text = "<em>{$text}</em>";
                        }

                        // Check if it's a heading based on font size
                        if ($fontSize && $fontSize >= 16) {
                            return "<h3>{$text}</h3>";
                        } elseif ($fontSize && $fontSize >= 14) {
                            return "<h4>{$text}</h4>";
                        }
                    }
                }

                $html .= $text;
            }
        }

        $html .= '</p>';
        return $html;
    }

    /**
     * Parse Text element
     */
    private function parseText($text)
    {
        $textContent = htmlspecialchars($text->getText());
        return "<p>{$textContent}</p>";
    }

    /**
     * Parse Table element
     */
    private function parseTable($table)
    {
        $html = '<div class="table-responsive"><table class="table table-bordered">';
        $rows = $table->getRows();

        foreach ($rows as $rowIndex => $row) {
            $html .= '<tr>';
            $cells = $row->getCells();

            foreach ($cells as $cell) {
                $cellHTML = '';
                $elements = $cell->getElements();

                foreach ($elements as $element) {
                    if (method_exists($element, 'getText')) {
                        $cellHTML .= htmlspecialchars($element->getText());
                    }
                }

                $tag = ($rowIndex === 0) ? 'th' : 'td';
                $html .= "<{$tag}>{$cellHTML}</{$tag}>";
            }

            $html .= '</tr>';
        }

        $html .= '</table></div>';
        return $html;
    }

    /**
     * Parse ListItem element
     */
    private function parseListItem($listItem)
    {
        $text = '';

        if (method_exists($listItem, 'getTextObject')) {
            $textObj = $listItem->getTextObject();
            if ($textObj && method_exists($textObj, 'getText')) {
                $text = htmlspecialchars($textObj->getText());
            }
        }

        return "<li>{$text}</li>";
    }

    /**
     * Get cache file path
     */
    private function getCacheFile($filename)
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        return $this->dataPath . '/' . md5($baseName) . '.json';
    }

    /**
     * Clear all cache
     */
    public function clearCache()
    {
        $files = glob($this->dataPath . '/*.json');

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        return count($files);
    }
}
