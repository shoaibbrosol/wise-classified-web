<?php

namespace App\Jobs;

use App\Models\AuctionSheet;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Http\Controllers\Web\Front\AuctionSheet\Traits\AuctionSheetTrait;

class AuctionImagesDownload implements ShouldQueue
{
    use Queueable;
    use AuctionSheetTrait;
    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $sheets =AuctionSheet::get();
        foreach ($sheets as $sheet){
            $data = json_decode($sheet->report_data,true);
            $data = $this->downloadImageFromUrl($data,$sheet->auction_id);
            $sheet->update(['report_data'=>json_encode($data)]);
        }
    }
}
