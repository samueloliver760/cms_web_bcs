<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpPresentation\IOFactory;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpPresentation\Style\Color;

class CeremonyController extends Controller
{
    public function index()
    {
        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $files = Storage::disk('public')->files('templete');

        $fileNames = array_map(function ($file) {
            return basename($file);
        }, array_filter($files, function ($fl) {
            return stripos(basename($fl), 'Ceremony') !== false;
        }));

        $baseScreen = Storage::disk('public')->files('image');

        $baseNames = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Header') !== false;
        }));;

        return view('view_data.generate_ceremony.index', $data, compact('fileNames', 'baseNames'));
    }

    public function getCeremony($competition_id)
    {
        $schedule = DB::table('event_schedules')
            ->select('event_schedules.eventschedule_id', 'event_schedules.schedule_name', 'event_schedules.schedule_desc', 'event_schedules.schedule_date', 'competitions.competition_slug')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->where('event_schedules.schedule_type', '=', 'ceremony')
            ->where('competitions.competition_id', '=', $competition_id)
            ->orderBy('event_schedules.schedule_date', 'asc')
            ->orderBy('event_schedules.start_time', 'asc')
            ->get();

        return response()->json($schedule);
    }

    public function datatable(Request $request)
    {
        $ceremony_slide_list = DB::table('ceremony_slides')
            ->select(
                'competitions.competition_slug',
                'event_schedules.schedule_name',
                'ceremony_slides.slide_order',
                'ceremony_slides.slide_type',
                'ceremony_slides.header',
                'ceremony_slides.performer_name',
                'ceremony_slides.speaker_name',
                'ceremony_slides.speaker_position',
                'ceremony_slides.province_name',
                'ceremony_slides.image_url',
                'ceremony_slides.choir_name',
                'ceremony_slides.conductor',
                'ceremony_slides.from',
                DB::raw("
            STRING_AGG(
                CASE
                    WHEN NULLIF(TRIM(ceremony_songprograms.song_composer), '') IS NOT NULL
                    THEN ceremony_songprograms.song_title || ', ' || ceremony_songprograms.song_composer
                    ELSE ceremony_songprograms.song_title
                END,
                '||'
                ORDER BY ceremony_songprograms.song_order ASC
            ) AS formatted_songs
        ")
            )
            ->join('event_schedules', 'ceremony_slides.event_schedule_id', 'event_schedules.eventschedule_id')
            ->leftJoin('ceremony_songprograms', 'ceremony_slides.ceremony_slide_id', 'ceremony_songprograms.ceremony_slide_id')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->groupBy(
                'competitions.competition_slug',
                'event_schedules.eventschedule_id',
                'event_schedules.schedule_name',
                'ceremony_slides.ceremony_slide_id',
                'ceremony_slides.slide_order',
                'ceremony_slides.slide_type',
                'ceremony_slides.header',
                'ceremony_slides.performer_name',
                'ceremony_slides.speaker_name',
                'ceremony_slides.speaker_position',
                'ceremony_slides.province_name',
                'ceremony_slides.image_url',
                'ceremony_slides.choir_name',
                'ceremony_slides.conductor',
                'ceremony_slides.from'
            );

        if ($request->filter_comp) {
            $ceremony_slide_list
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_event) {
            $ceremony_slide_list
                ->where('event_schedules.eventschedule_id', $request->filter_event);
        }


        return DataTables::of($ceremony_slide_list)
            ->make(true);
    }

    public function convert(Request $request)
    {
        ini_set('max_execution_time', 600);
        set_time_limit(600);

        ini_set('memory_limit', '2048M');

        $ceremony_slide_list = DB::table('ceremony_slides')
            ->select(
                'competitions.competition_slug',
                'event_schedules.schedule_name',
                'ceremony_slides.slide_order',
                'ceremony_slides.slide_type',
                'ceremony_slides.header',
                'ceremony_slides.performer_name',
                'ceremony_slides.speaker_name',
                'ceremony_slides.speaker_position',
                'ceremony_slides.province_name',
                'ceremony_slides.image_url',
                'ceremony_slides.choir_name',
                'ceremony_slides.conductor',
                'ceremony_slides.from',
                DB::raw("
CASE
    WHEN ceremony_songprograms.song_composer IS NOT NULL
         AND ceremony_songprograms.song_composer <> ''
    THEN ceremony_songprograms.song_title || ', ' || ceremony_songprograms.song_composer
    ELSE ceremony_songprograms.song_title
END AS formatted_songs
        ")
            )
            ->join(
                'event_schedules',
                'ceremony_slides.event_schedule_id',
                'event_schedules.eventschedule_id'
            )
            ->leftJoin(
                'ceremony_songprograms',
                'ceremony_slides.ceremony_slide_id',
                'ceremony_songprograms.ceremony_slide_id'
            )
            ->join(
                'competitions',
                'event_schedules.competition_id',
                'competitions.competition_id'
            )
            ->orderBy('ceremony_slides.slide_order')
            ->groupBy(
                'competitions.competition_slug',
                'event_schedules.schedule_name',
                'ceremony_slides.ceremony_slide_id',
                'ceremony_slides.slide_order',
                'ceremony_slides.slide_type',
                'ceremony_slides.header',
                'ceremony_slides.performer_name',
                'ceremony_slides.speaker_name',
                'ceremony_slides.speaker_position',
                'ceremony_slides.province_name',
                'ceremony_slides.image_url',
                'ceremony_slides.choir_name',
                'ceremony_slides.conductor',
                'ceremony_slides.from',
                'ceremony_songprograms.song_composer',
                'ceremony_songprograms.song_title',
            );

        if ($request->filter_comp) {
            $ceremony_slide_list
                ->where('competitions.competition_id', $request->filter_comp);
        }

        $fileName = $request->input('file_dropdown');
        $baseScreen = $request->input('selected_base');

        $ceremony_slide_list = $ceremony_slide_list->get();

        $template = storage_path('app/public/templete/' . $fileName);

        $presentation = IOFactory::load($template);

        $speaker_templete = $presentation->getSlide(0);
        $specialperform_templete = $presentation->getSlide(1);
        $header_templete = $presentation->getSlide(2);
        $pop_templete = $presentation->getSlide(3);
        $perform_templete = $presentation->getSlide(4);
        $blank_templete = $presentation->getSlide(5);


        $speakerShapes = $speaker_templete->getShapeCollection();
        $headerShapes = $header_templete->getShapeCollection();
        $spShapes = $specialperform_templete->getShapeCollection();
        $popShape = $pop_templete->getShapeCollection();
        $performanceShape = $perform_templete->getShapeCollection();
        $blankShape = $blank_templete->getShapeCollection();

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

        $baseBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
        $baseBg->setPath($compressedPath);

        foreach ($ceremony_slide_list as $crm) {

            if ($crm->slide_type == 'blank') {
                $blankSlide = $presentation->createSlide();
                $imagePath = $crm->image_url;

                if (!empty($imagePath)) {
                    $response = Http::get($imagePath);

                    if ($response->successful()) {
                        $tempFilePath = tempnam(sys_get_temp_dir(), 's3_img_') . '.png'; // Optional: add extension
                        file_put_contents($tempFilePath, $response->body());
                        $imageBG = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                        $imageBG->setPath($tempFilePath);

                        $blankSlide->setBackground(clone $imageBG);
                    }
                }

                foreach ($blankShape as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true); // Lepas dari container lama
                    $blankSlide->addShape($clonedShape);
                }

                $this->fillCeremonySlide($blankSlide, $crm);
            }

            if ($crm->slide_type == 'speech') {
                $speakerSlide = $presentation->createSlide();
                $speakerSlide->setBackground(clone $baseBg);

                foreach ($speakerShapes as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true); // Lepas dari container lama
                    $speakerSlide->addShape($clonedShape);
                }

                $this->fillCeremonySlide($speakerSlide, $crm);
            }

            if ($crm->slide_type == 'header_only') {
                $headerSlide = $presentation->createSlide();
                $headerSlide->setBackground(clone $baseBg);

                foreach ($headerShapes as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true); // Lepas dari container lama

                    $headerSlide->addShape($clonedShape);
                }

                $this->fillCeremonySlide($headerSlide, $crm);
            }

            if ($crm->slide_type == 'two_line_templete') {
                $spSlide = $presentation->createSlide();
                $spSlide->setBackground(clone $baseBg);

                foreach ($spShapes as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true); // Lepas dari container lama
                    $spSlide->addShape($clonedShape);
                }

                $this->fillCeremonySlide($spSlide, $crm);
            }

            if ($crm->slide_type == 'pop') {
                $popSlide = $presentation->createSlide();
                $popSlide->setBackground(clone $baseBg);

                foreach ($popShape as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true); // Lepas dari container lama
                    $popSlide->addShape($clonedShape);
                }

                $this->fillCeremonySlide($popSlide, $crm);
            }

            if ($crm->slide_type == 'performance') {
                $performanceSlide = $presentation->createSlide();
                $performanceSlide->setBackground(clone $baseBg);

                foreach ($performanceShape as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true); // Lepas dari container lama
                    $performanceSlide->addShape($clonedShape);
                }

                $this->fillCeremonySlide($performanceSlide, $crm);
            }
        }

        $filename = 'Slide Ceremony ' . $ceremony_slide_list->first()->competition_slug . '.pptx';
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

    private function fillCeremonySlide($slide, $crm)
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

                        $element->getFont()->setColor(new Color('FFFFFFFF'));
                        $element->getFont()->setName('Bricolage Grotesque 14pt');
                    }
                }

                if (empty($runs)) {
                    continue;
                }

                if ($crm->slide_type == 'speech') {
                    $fullText = str_replace(
                        '{{speaker_position}}',
                        $crm->speaker_position,
                        $fullText
                    );

                    $fullText = str_replace(
                        '{{speech_header}}',
                        $crm->header,
                        $fullText
                    );

                    $fullText = str_replace(
                        '{{speaker_name}}',
                        $crm->speaker_name,
                        $fullText
                    );
                }

                if ($crm->slide_type == 'pop') {
                    $fullText = str_replace(
                        '{{province_name}}',
                        $crm->province_name,
                        $fullText
                    );
                }

                if ($crm->slide_type == 'header_only') {
                    $fullText = str_replace(
                        '{{header_name}}',
                        $crm->header,
                        $fullText
                    );
                }

                if ($crm->slide_type == 'two_line_templete') {
                    $fullText = str_replace(
                        '{{performer_name}}',
                        $crm->performer_name,
                        $fullText
                    );

                    $fullText = str_replace(
                        '{{sp_header}}',
                        $crm->header,
                        $fullText
                    );
                }

                if ($crm->slide_type == 'performance') {
                    if (strpos($fullText, '{{conductor}}') !== false) {

                        $fontSize = $runs[0]->getFont()->getSize();

                        foreach ($runs as $run) {
                            $run->setText('');
                        }

                        $runs[0]->setText(
                            $crm->conductor ? 'Conducted by ' : ''
                        );

                        if ($crm->conductor) {

                            $originalFont = $runs[0]->getFont();

                            $boldRun = $paragraph->createTextRun($crm->conductor);

                            $boldRun->getFont()
                                ->setName($originalFont->getName())
                                ->setSize($originalFont->getSize())
                                ->setBold(true)
                                ->setItalic($originalFont->isItalic())
                                ->setUnderline($originalFont->getUnderline())
                                ->setColor(new Color('FFFFFFFF'));
                        }

                        continue;
                    }

                    $fullText = str_replace(
                        '{{choir_name}}',
                        $crm->choir_name ?? '',
                        $fullText
                    );

                    $fullText = str_replace(
                        '{{from}}',
                        $crm->from ?? '',
                        $fullText
                    );

                    $songsArray = explode('||', $crm->formatted_songs);

                    $formattedSongsText = implode(PHP_EOL, $songsArray);

                    $fullText = str_replace(
                        '{{song_program}}',
                        $formattedSongsText,
                        $fullText
                    );
                }

                $runs[0]->setText($fullText);

                for ($i = 1; $i < count($runs); $i++) {
                    $runs[$i]->setText('');
                }
            }
        }
    }
}
