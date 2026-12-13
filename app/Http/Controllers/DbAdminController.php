<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Lagdo\DbAdmin\Support\Facade\Export;
use Lagdo\DbAdmin\Support\Facade\Import;
use Lagdo\DbAdmin\Support\Service\Export\ExportService;
use Lagdo\DbAdmin\Support\Service\Import\ImportService;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Closure;

use function flush;
use function is_a;
use function ob_flush;
use function ob_get_level;
use function response;
use function session;

class DbAdminController
{
    /**
     * @param string $output
     *
     * @return void
     */
    private function write(string $output)
    {
        echo $output;
        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }

    /**
     * @param string $filename
     *
     * @return Response|StreamedResponse
     */
    public function export(string $filename): Response|StreamedResponse
    {
        /** @var ExportService */
        $service = Export::instance();
        $options = $service->options($filename, ['timeLimit' => 0]);
        $outputs = $options === null ? null : $service->export($options);
        if ($outputs === null) {
            return response("Unable to export file $filename.")
                ->header('Content-Type', 'text/plain')
                ->setStatusCode(403);
        }

        // Unlock the session before starting the streaming.
        session()->save();
        return response()->streamDownload(function() use($outputs) {
            // The returned value is a closure.
            if (is_a($outputs, Closure::class)) {
                $outputs($this->write(...));
                return;
            }

            // The returned value is a generator.
            foreach ($outputs as $output) {
                $this->write($output);
            }
        }, $options->filename(), [
            'Content-Type' => $options->contentType(),
            'Content-Disposition' => $options->contentDisposition(),
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * @param string $filename
     *
     * @return Response|StreamedResponse
     */
    public function import(string $filename): Response|StreamedResponse
    {
        /** @var ImportService */
        $service = Import::instance();
        $options = $service->options($filename, ['timeLimit' => 0]);
        $outputs = $options === null ? null : $service->import($options);
        if ($outputs === null) {
            return response("Unable to import file $filename.")
                ->header('Content-Type', 'text/plain')
                ->setStatusCode(403);
        }

        // Unlock the session before starting the streaming.
        session()->save();

        return response()->streamDownload(function() use($outputs) {
            foreach ($outputs as $output) {
                $this->write($output);
            }
        }, $options->file['log'], [
            'Content-Type' => $options->contentType(),
            'Content-Disposition' => $options->contentDisposition(),
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
