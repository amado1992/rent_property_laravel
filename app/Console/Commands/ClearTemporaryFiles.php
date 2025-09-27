<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Common\Models\TemporaryFile;

class ClearTemporaryFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clear_temporary_files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command cleans the directory of temporary files';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::info("Run the clear_temporary_files command on the day " . Carbon::now()->format('d/m/Y g:i A'));
        Log::info("--------------------------------------------------------------");

        $temporaryFiles = TemporaryFile::where('created_at', '<', Carbon::yesterday())->get();
        foreach ($temporaryFiles as $temporaryFile) {
            $temporaryFile->delete();
        }

        Log::info("--------------------------------------------------------------");
        Log::info("Final execution the clear_temporary_files command on the day " . Carbon::now()->format('d/m/Y g:i A'));
    }
}
