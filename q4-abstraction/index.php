
<?php
// declare(strict_types=1);

// Name: Esther Donkor
// Student ID: 23437411
// Question 4: Abstraction - Report Exporters
interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . "\n"
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = empty($rows) ? [] : array_keys($rows[0]);
        $lines = [];

        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# " . $this->title . "\n\n"
            . "| " . implode(" | ", $columns) . " |\n"
            . "| " . implode(" | ", array_fill(
                0,
                count($columns),
                "---"
            )) . " |";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . "/output";

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $path = $directory . "/" . $basename
        . "." . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}

// TEST PROGRAM

$rows = [
    ["Name" => "Esther", "Score" => 85],
    ["Name" => "Ama", "Score" => 75],
    ["Name" => "John", "Score" => 68]
];

$csv = new CsvExporter("Student Report", "2026-12-27");
$markdown = new MarkdownExporter("Student Report", "2026-12-27");

echo "===== CSV REPORT =====\n";
echo $csv->export($rows) . "\n\n";

echo "===== MARKDOWN REPORT =====\n";
echo $markdown->export($rows) . "\n\n";

echo "===== SAVED FILES =====\n";
echo saveReport($csv, $rows, "students") . "\n";
echo saveReport($markdown, $rows, "students") . "\n";

// Test abstract class instantiation
echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $invalid = new ReportExporter("Test", "2026-12-27");
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}
