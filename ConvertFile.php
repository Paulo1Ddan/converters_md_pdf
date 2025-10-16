<?php

use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'vendor/autoload.php';

class ConvertFile
{

    private array $file;
    private string $fileContent;
    private string $fileName;

    public function __construct(array $file)
    {
        $this->file = $file;
    }

    public function getFile(): array
    {
        return $this->file;
    }

    public function validate(): string
    {
        if ($this->file['error'] === 4) {
            return "O arquivo não foi enviado.";
        } else if (!str_contains($this->file["full_path"], ".md")) {
            return "O arquivo deve ser um markdown (.md).";
        }

        return "";
    }

    private function extractFile()
    {
        $filename = $this->file['tmp_name'];
        $this->fileName = $this->file['name'];
        $this->fileContent = file_get_contents($filename);
    }

    public function ConvertFile()
    {
        $this->extractFile();

        $parserdown = new Parsedown();

        $mdToHtml = $parserdown->text($this->fileContent);

        $this->htmlToPdf($mdToHtml);

        exit;
    }

    private function htmlToPdf(string $html)
    {
        $options = new Options();
        $options->setIsRemoteEnabled(true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        ob_end_clean();
        $dompdf->stream($this->fileName, ["Attachment" => false]);
        exit;
    }
}
