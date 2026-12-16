<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ParticipantCategories;
use App\Models\Provinces;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Monolog\Logger;
use PhpOffice\PhpPresentation\IOFactory;
use PhpOffice\PhpPresentation\Style\Color;
use Yajra\DataTables\Facades\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;

class PerformanceOrderController extends Controller
{
    public function index()
    {
        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['comptype'] = DB::table('competition_types')
            ->select('*')
            ->get();

        $data['roundtype'] = DB::table('round_types')
            ->select('*')
            ->get();

        $data['competition_date'] = DB::table('competitions')
            ->select('competition_start', 'competition_end')
            ->get();

        $files = Storage::disk('public')->files('templete');

        $fileNames = array_map(function ($file) {
            return basename($file);
        }, array_filter($files, function ($fl) {
            return stripos(basename($fl), 'Performance Order') !== false;
        }));

        $baseScreen = Storage::disk('public')->files('image');

        $baseNames = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Header') !== false;
        }));;

        return view('view_data.performance_order.index', $data, compact('fileNames', 'baseNames'));
    }

    public function datatable(Request $request)
    {
        $performance_order = DB::table('participant_categories')
            ->select(
                'competitions.competition_slug',
                'participant_categories.parcat_id',
                'participant_categories.register_id',
                'participants.participant_name',
                'countries.country_name',
                'provinces.province_name',
                'cities.city_name',
                'participant_categories.perform_order',
                'competition_types.comtype_name',
                'round_types.roundtype_name',
                'categories.category_name',
                'songs.song1_title',
                'songs.song1_composer',
                'songs.song2_title',
                'songs.song2_composer',
                'event_schedules.schedule_date'
            )
            ->selectRaw("CASE WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NOT NULL THEN CONCAT(c1.conductor_name, ' / ', c2.conductor_name)
                         WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NULL THEN c1.conductor_name 
                        ELSE NULL END AS conductor")
            ->selectRaw("CASE WHEN cities.province_id IS NULL AND cities.city_id IS NOT NULL AND cities.country_id IS NOT NULL THEN concat(cities.city_name, ' - ', countries.country_name)
                        WHEN cities.province_id IS NULL AND cities.country_id IS NULL AND cities.city_id IS NOT NULL THEN cities.city_name
                        ELSE concat(cities.city_name, ', ' , provinces.province_name, ' - ',countries.country_name) END AS from")
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->leftJoin('songs', 'participant_categories.parcat_id', 'songs.parcat_id')
            ->leftJoin('event_schedules', 'participant_categories.schedule_id', 'event_schedules.eventschedule_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->leftJoin('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->where('participant_categories.is_active', '=', true);

        if ($request->filter_comp) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp);
        }

        if ($request->filter_roundtype) {
            $performance_order
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_comptype == 'Solo') {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '=', 'CT-0002');
        }

        if ($request->filter_comp && $request->filter_comptype == 'Choir') {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '!=', 'CT-0002');
        }

        if ($request->filter_comp && $request->filter_comptype == 'Solo' && $request->filter_roundtype) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '=', 'CT-0002')
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_comptype == 'Choir' && $request->filter_roundtype) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '!=', 'CT-0002')
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_comptype == 'Solo' && $request->filter_date) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '=', 'CT-0002')
                ->where('event_schedules.schedule_date', $request->filter_date);
        }

        if ($request->filter_comp && $request->filter_comptype == 'Choir' && $request->filter_date) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '!=', 'CT-0002')
                ->where('event_schedules.schedule_date', $request->filter_date);
        }

        if ($request->filter_date) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('event_schedules.schedule_date', $request->filter_date);
        }

        if ($request->filter_comp && $request->filter_date) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('event_schedules.schedule_date', $request->filter_date);
        }

        if ($request->filter_comp && $request->filter_roundtype) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_session) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.schedule_id', $request->filter_session);
        }

        return DataTables::of($performance_order)
            ->make(true);
    }

    public function moveOrder(Request $request)
    {
        $slideId = $request->input('parcat_id');
        $direction = $request->input('direction');

        $currentSlide = ParticipantCategories::find($slideId);
        if (!$currentSlide) {
            return response()->json(['status' => 0, 'message' => 'Slide tidak ditemukan.']);
        }

        $scheduleId = $currentSlide->schedule_id;
        $competition = $currentSlide->competition_id; // Bisa langsung ambil dari model jika sudah terload

        $changedOrder = null;

        if ($direction === 'add') {
            // Ambil perform_order terakhir yang bukan NULL berdasarkan competition_id
            $lastOrder = DB::table('participant_categories')
                ->where('competition_id', '=', $competition)
                ->whereNotNull('perform_order')
                ->orderBy('perform_order', 'desc')
                ->value('perform_order');

            if (!$lastOrder) {
                // Jika belum ada data sama sekali, mulai dari 001 dengan prefix default (misal "000")
                // Sesuaikan prefix jika struktur data Anda berbeda
                $changedOrder = '001';
            } else {
                // Ambil prefix dan increment angka terakhir + 1
                $prefixNewOrder = substr($lastOrder, 0, -3);
                $lastOrd = (int)substr($lastOrder, -3);
                $addOrd = $lastOrd + 1;
                $changedOrder = $prefixNewOrder . str_pad($addOrd, 3, '0', STR_PAD_LEFT);
            }
        } else {
            // Logika untuk 'up' atau 'down'
            $prefixOrder = substr($currentSlide->perform_order, 0, -3);
            $currentOrder = substr($currentSlide->perform_order, -3);
            $currentOrderinNum = (int)$currentOrder;

            $targetOrder = 0;
            if ($direction === 'up') {
                $targetOrder = $currentOrderinNum - 1;
            } else if ($direction === 'down') {
                $targetOrder = $currentOrderinNum + 1;
            }

            // Validasi agar tidak kurang dari 1
            if ($targetOrder < 1) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Posisi sudah berada di paling atas!'
                ]);
            }

            $changedOrder = $prefixOrder . str_pad($targetOrder, 3, '0', STR_PAD_LEFT);
        }

        // Proses Transaksi Database untuk Update & Swap
        DB::transaction(function () use ($currentSlide, $changedOrder, $scheduleId, $direction) {
            $targetSlide = ParticipantCategories::where('schedule_id', $scheduleId)
                ->where('perform_order', $changedOrder)
                ->first();

            if ($targetSlide && $direction !== 'add') {
                $targetSlide->perform_order = $currentSlide->perform_order;
                $targetSlide->save();
            }

            $currentSlide->perform_order = $changedOrder;
            $currentSlide->save();
        });

        return response()->json([
            'status' => 1,
            'message' => 'The position has been moved!'
        ]);
    }
    public function convert(Request $request)
    {
        ini_set('max_execution_time', 600);
        set_time_limit(600);

        ini_set('memory_limit', '2048M');

        $performance_order = DB::table('participant_categories')
            ->select(
                'competitions.competition_slug',
                'participant_categories.register_id',
                'participants.participant_name AS participant_name',
                'participant_categories.perform_order',
                'competition_types.comtype_name',
                'competition_types.comptype_id',
                'round_types.roundtype_id',
                'round_types.roundtype_name',
                'categories.category_code',
                'categories.category_name',
                'songs.song1_title',
                'songs.song1_composer',
                'songs.song2_title',
                'songs.song2_composer',
            )
            ->selectRaw("CASE WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NOT NULL THEN CONCAT(c1.conductor_name, ' / ', c2.conductor_name)
                         WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NULL THEN c1.conductor_name 
                        ELSE NULL END AS conductor")
            ->selectRaw("CASE WHEN cities.province_id IS NULL AND cities.city_id IS NOT NULL AND cities.country_id IS NOT NULL THEN concat(cities.city_name, ' - ', countries.country_name)
                        WHEN cities.province_id IS NULL AND cities.country_id IS NULL AND cities.city_id IS NOT NULL THEN cities.city_name
                        ELSE concat(cities.city_name, ', ' , provinces.province_name, ' - ',countries.country_name) END AS from")
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->leftJoin('songs', 'participant_categories.parcat_id', 'songs.parcat_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->leftJoin('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->leftJoin('event_schedules', 'participant_categories.schedule_id', 'event_schedules.eventschedule_id')
            ->where('participant_categories.is_active', '=', true)
            ->orderBy('participant_categories.perform_order', 'asc');

        if ($request->filter_comp) {
            $performance_order->where(
                'participant_categories.competition_id',
                $request->filter_comp
            );
        }

        if ($request->filter_date) {
            $performance_order
                ->where('event_schedules.schedule_date', $request->filter_date);
        }

        if ($request->filter_roundtype) {
            $performance_order->where(
                'participant_categories.roundtype_id',
                $request->filter_roundtype
            );
        }

        if ($request->filter_session) {
            $performance_order->where(
                'participant_categories.schedule_id',
                $request->filter_session
            );
        }

        $fileName = $request->input('file_dropdown');
        $baseScreen = $request->input('selected_base');

        $performance_order = $performance_order->get();

        $template = storage_path('app/public/templete/' . $fileName);

        $presentation = IOFactory::load($template);

        $templateSlideChoir = $presentation->getSlide(0);
        $templeteSlideSolo = $presentation->getSlide(1);

        $imgPath = storage_path('app/public/image/' . $baseScreen);

        $manager = new ImageManager(new Driver());
        $image = $manager->decodePath($imgPath);

        $compressedPath = storage_path(
            'app/public/image_compress' .
                pathinfo($baseScreen, PATHINFO_FILENAME) . '.jpg'
        );

        $encoded = $image->encodeUsingFormat(
            Format::JPEG,
            quality: 40
        );

        $encoded->save($compressedPath);

        foreach ($performance_order as $po) {

            if ($po->comptype_id != 'CT-0002') {
                $poChoirSlide = $presentation->createSlide();
                $poBG = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                $poBG->setPath($compressedPath);
                $poChoirSlide->setBackground($poBG);

                $templateShapes = $templateSlideChoir->getShapeCollection();
                foreach ($templateShapes as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true);
                    $poChoirSlide->addShape($clonedShape);
                }

                $this->fillPerformanceSlide($poChoirSlide, $po);
            } else {
                $poSoloSlide = $presentation->createSlide();
                $poBG = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                $poBG->setPath($compressedPath);
                $poSoloSlide->setBackground($poBG);

                $templateShapes = $templeteSlideSolo->getShapeCollection();
                foreach ($templateShapes as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true);
                    $poSoloSlide->addShape($clonedShape);
                }

                $this->fillPerformanceSlide($poSoloSlide, $po);
            }
        }

        $filename = 'Slide Performance Order ' . $performance_order->first()->competition_slug . '.pptx';
        $path = storage_path('app/' . $filename);

        $writer = IOFactory::createWriter(
            $presentation,
            'PowerPoint2007'
        );

        $writer->save($path);

        return response()
            ->download($path)
            ->deleteFileAfterSend(true);
    }

    private function fillPerformanceSlide($slide, $po)
    {
        foreach ($slide->getShapeCollection() as $shape) {

            if (!$shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                continue;
            }

            foreach ($shape->getParagraphs() as $paragraph) {

                $elements = $paragraph->getRichTextElements();

                $runs = [];
                $fullText = '';

                foreach ($elements as $element) {
                    if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                        $runs[] = $element;
                        $fullText .= $element->getText();
                    }
                }

                if (empty($runs)) {
                    continue;
                }

                if (strpos($fullText, '{{conductor}}') !== false) {

                    $fontSize = $runs[0]->getFont()->getSize();

                    foreach ($runs as $run) {
                        $run->setText('');
                    }

                    $runs[0]->setText(
                        $po->conductor ? 'Conducted by ' : ''
                    );

                    if ($po->conductor) {

                        $originalFont = $runs[0]->getFont();

                        $boldRun = $paragraph->createTextRun($po->conductor);

                        $boldRun->getFont()
                            ->setName($originalFont->getName())
                            ->setSize($originalFont->getSize())
                            ->setBold(true)
                            ->setItalic($originalFont->isItalic())
                            ->setUnderline($originalFont->getUnderline());
                    }

                    continue;
                }

                if (strpos($fullText, '{{song_1}}') !== false) {
                    $this->replaceSong(
                        $paragraph,
                        '{{song_1}}',
                        $po->song1_title ? $po->song1_title :  '',
                        $po->song1_composer ? $po->song1_composer :  ''
                    );

                    continue;
                }

                if (strpos($fullText, '{{song_2}}') !== false) {
                    $this->replaceSong(
                        $paragraph,
                        '{{song_2}}',
                        $po->song2_title ? $po->song2_title : '',
                        $po->song2_composer ? $po->song2_composer :  ''
                    );

                    continue;
                }

                if ($po->roundtype_id == 'RT-0002') {
                    if ($po->comptype_id == 'CT-0001') {
                        $fullText = str_replace(
                            '{{competition_type}}',
                            strtoupper($po->roundtype_name) . " CHOIR" ?? '',
                            $fullText
                        );
                    } else {
                        $fullText = str_replace(
                            '{{competition_type}}',
                            strtoupper($po->roundtype_name) . " SOLO" ?? '',
                            $fullText
                        );
                    }
                } else if ($po->roundtype_id == 'RT-0003') {
                    $fullText = str_replace(
                        '{{competition_type}}',
                        "CHOIR " . strtoupper($po->roundtype_name) ?? '',
                        $fullText
                    );
                } else {
                    $fullText = str_replace(
                        '{{competition_type}}',
                        strtoupper($po->comtype_name) ?? '',
                        $fullText
                    );
                }

                // $fullText = str_replace(
                //     '{{category}}',
                //     $po->category_code . '. '  . $po->category_name ?? '',
                //     $fullText
                // );

                $fullText = str_replace(
                    '{{category}}',
                    $po->category_name ?? '',
                    $fullText
                );

                if (strpos($fullText, '{{choir_name}}') !== false) {

                    $paragraph->getAlignment()
                        ->setVertical(
                            \PhpOffice\PhpPresentation\Style\Alignment::VERTICAL_BOTTOM
                        );

                    $fullText = str_replace(
                        '{{choir_name}}',
                        $po->participant_name ?? '',
                        $fullText
                    );

                    $runs[0]->setText($fullText);

                    for ($i = 1; $i < count($runs); $i++) {
                        $runs[$i]->setText('');
                    }

                    continue;
                }

                $fullText = str_replace(
                    '{{from}}',
                    $po->from ?? '',
                    $fullText
                );

                $song1 = $po->song1_title ?? '';

                if (!empty($po->song1_composer)) {
                    $song1 .= ', ' . $po->song1_composer;
                }

                $fullText = str_replace(
                    '{{song_1}}',
                    $song1,
                    $fullText
                );

                $song2 = $po->song2_title ?? '';

                if (!empty($po->song2_composer)) {
                    $song2 .= ', ' . $po->song2_composer;
                }

                $fullText = str_replace(
                    '{{song_2}}',
                    $song2,
                    $fullText
                );

                $runs[0]->setText($fullText);

                for ($i = 1; $i < count($runs); $i++) {
                    $runs[$i]->setText('');
                }
            }
        }
    }

    private function replaceSong($paragraph, $placeholder, $title, $composer)
    {
        $elements = $paragraph->getRichTextElements();

        $runs = [];
        $fullText = '';

        foreach ($elements as $element) {
            if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                $runs[] = $element;
                $fullText .= $element->getText();
            }
        }

        if (empty($runs) || strpos($fullText, $placeholder) === false) {
            return;
        }

        // Save original font size
        $fontSize = $runs[0]->getFont()->getSize();
        $originalFont = $runs[0]->getFont();

        // Clear existing runs
        foreach ($runs as $run) {
            $run->setText('');
        }

        // Song title - BOLD
        if ($title) {
            $titleRun = $runs[0];
            $titleRun->setText($title);
            $titleRun->getFont()
                ->setSize($fontSize)
                ->setBold(true);

            // Composer - NORMAL
            if ($composer) {
                $composerRun = $paragraph->createTextRun(', ' . $composer);
                $composerRun->getFont()
                    ->setName($originalFont->getName())
                    ->setSize($fontSize)
                    ->setBold(false);
            }
        }
    }

    public function getSessionList($competition_id)
    {
        $schedule = DB::table('event_schedules')
            ->select('event_schedules.eventschedule_id', 'event_schedules.schedule_name', 'event_schedules.schedule_desc', 'event_schedules.schedule_date', 'competitions.competition_slug')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->where('event_schedules.schedule_type', '=', 'competition')
            ->where('competitions.competition_id', '=', $competition_id)
            ->orderBy('event_schedules.schedule_date', 'asc')
            ->orderBy('event_schedules.start_time', 'asc')
            ->get();

        return response()->json($schedule);
    }

    public function getDateInterval($competition_id)
    {
        $date = DB::table('competitions')
            ->select('competitions.competition_start', 'competitions.competition_end')
            ->join('participant_categories', 'competitions.competition_id', 'participant_categories.competition_id')
            ->join('event_schedules', 'participant_categories.schedule_id', 'event_schedules.eventschedule_id')
            ->where('competitions.competition_id', '=', $competition_id)
            ->where('event_schedules.schedule_type', '=', 'competition')
            ->get();

        return response()->json($date);
    }
}
