<?php

namespace App\Http\Controllers;

use App\Models\EventFesitvals;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use PhpOffice\PhpPresentation\IOFactory;
use Intervention\Image\Format;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpPresentation\Style\Color;

class GenerateNCController extends Controller
{
    public function index()
    {
        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.is_active', '=', TRUE)
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();


        $data['event_festival'] = DB::table('event_festivals')
            ->select('*')
            ->whereIn('event_festivals.festival_id', ['FV-0001', 'FV-0003'])
            ->get();

        $files = Storage::disk('public')->files('templete');

        $fileNames = array_map(function ($file) {
            return basename($file);
        }, array_filter($files, function ($fl) {
            return stripos(basename($fl), 'NC') !== false;
        }));

        $baseScreen = Storage::disk('public')->files('image');

        $baseNames = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Header') !== false;
        }));;

        return view('view_data.generate_noncompe.index', $data, compact('fileNames', 'baseNames'));
    }

    public function datatable(Request $request)
    {
        $noncompeList = DB::table('non_competitions')
            ->select(
                'non_competitions.noncompe_id',
                'festivals.festival_name',
                'event_festivals.festival_date',
                'competitions.competition_slug',
                'participants.participant_name',
                'countries.country_name',
                'provinces.province_name',
                'cities.city_name',
                'non_competitions.order',
                'non_competitions.created_at',
                'non_competitions.updated_at',
                'non_competitions.conductor_id',
                'conductors.conductor_name',
                'non_competitions.song1_title',
                'non_competitions.song1_composer',
                'non_competitions.song2_title',
                'non_competitions.song2_composer',
                'non_competitions.is_active',
            )
            ->selectRaw("CASE WHEN cities.province_id IS NULL AND cities.city_id IS NOT NULL AND cities.country_id IS NOT NULL THEN concat(cities.city_name, ' - ', countries.country_name)
                        WHEN cities.province_id IS NULL AND cities.country_id IS NULL AND cities.city_id IS NOT NULL THEN cities.city_name
                        ELSE concat(cities.city_name, ', ' , provinces.province_name, ' - ',countries.country_name) END AS from")
            ->join('event_festivals', 'non_competitions.evfestival_id', 'event_festivals.evfestival_id')
            ->join('festivals', 'event_festivals.festival_id', 'festivals.festival_id')
            ->join('competitions', 'event_festivals.competition_id', 'competitions.competition_id')
            ->join('participants', 'non_competitions.participant_id', 'participants.participant_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->leftJoin('conductors', 'non_competitions.conductor_id', 'conductors.conductor_id');

        if ($request->filter_comp) {
            $noncompeList
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_festival) {
            $noncompeList
                ->where('event_festivals.evfestival_id', '=', $request->filter_festival);
        }

        if ($request->filter_comp && $request->filter_festival) {
            $noncompeList
                ->where('event_festivals.evfestival_id', '=', $request->filter_festival)
                ->where('competitions.competition_id', '=', $request->filter_comp);
        }

        return DataTables::of($noncompeList)
            ->make(true);
    }

    public function getEVFestival($competition_id)
    {
        return EventFesitvals::where('competition_id', $competition_id)
            ->whereIn('festival_id', ['FV-0001', 'FV-0003'])
            ->orderBy('festival_date', 'asc')
            ->get();
    }

    public function convert(Request $request)
    {
        ini_set('max_execution_time', 600);
        set_time_limit(600);

        ini_set('memory_limit', '2048M');

        $noncompeList = DB::table('non_competitions')
            ->select(
                'non_competitions.noncompe_id',
                'festivals.festival_id',
                'festivals.festival_name',
                'event_festivals.festival_date',
                'event_festivals.evfestival_desc',
                'competitions.competition_slug',
                'participants.participant_name',
                'countries.country_name',
                'provinces.province_name',
                'cities.city_name',
                'non_competitions.order',
                'non_competitions.created_at',
                'non_competitions.updated_at',
                'non_competitions.conductor_id',
                'conductors.conductor_name',
                'non_competitions.song1_title',
                'non_competitions.song1_composer',
                'non_competitions.song2_title',
                'non_competitions.song2_composer',
                'non_competitions.is_active',
            )
            ->selectRaw("CASE WHEN cities.province_id IS NULL AND cities.city_id IS NOT NULL AND cities.country_id IS NOT NULL THEN concat(cities.city_name, ' - ', countries.country_name)
                        WHEN cities.province_id IS NULL AND cities.country_id IS NULL AND cities.city_id IS NOT NULL THEN cities.city_name
                        ELSE concat(cities.city_name, ', ' , provinces.province_name, ' - ',countries.country_name) END AS from")
            ->join('event_festivals', 'non_competitions.evfestival_id', 'event_festivals.evfestival_id')
            ->join('festivals', 'event_festivals.festival_id', 'festivals.festival_id')
            ->join('competitions', 'event_festivals.competition_id', 'competitions.competition_id')
            ->join('participants', 'non_competitions.participant_id', 'participants.participant_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->leftJoin('conductors', 'non_competitions.conductor_id', 'conductors.conductor_id')
            ->orderBy('non_competitions.order', 'asc');

        if ($request->filter_comp) {
            $noncompeList
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_festival) {
            $noncompeList
                ->where('event_festivals.evfestival_id', '=', $request->filter_festival);
        }

        if ($request->filter_comp && $request->filter_festival) {
            $noncompeList
                ->where('event_festivals.evfestival_id', '=', $request->filter_festival)
                ->where('competitions.competition_id', '=', $request->filter_comp);
        }

        $fileName = $request->input('file_dropdown');
        $baseScreen = $request->input('selected_base');

        $noncompeSlide = $noncompeList->get();

        $template = storage_path('app/public/templete/' . $fileName);

        $presentation = IOFactory::load($template);

        $templateSlide = $presentation->getSlide(0);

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

        foreach ($noncompeSlide as $ncs) {

            $ncsSlide = $presentation->createSlide();
            $ncsBG = new \PhpOffice\PhpPresentation\Slide\Background\Image();
            $ncsBG->setPath($compressedPath);
            $ncsSlide->setBackground($ncsBG);

            $templateShapes = $templateSlide->getShapeCollection();
            foreach ($templateShapes as $shape) {
                $clonedShape = unserialize(serialize($shape));
                $clonedShape->setContainer(null, true); // Lepas dari container lama
                $ncsSlide->addShape($clonedShape);
            }

            $this->fillNCSlide($ncsSlide, $ncs);
        }

        $presentation->removeSlideByIndex(0);

        $filename = 'Slide Non Competition ' . $noncompeList->first()->competition_slug . '.pptx';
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

    private function fillNCSlide($slide, $ncs)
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
                        $ncs->conductor_name ? 'Conducted by ' : ''
                    );

                    if ($ncs->conductor_name) {

                        $originalFont = $runs[0]->getFont();

                        $boldRun = $paragraph->createTextRun($ncs->conductor_name);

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

                if (strpos($fullText, '{{song_1}}') !== false) {
                    $this->replaceSong(
                        $paragraph,
                        '{{song_1}}',
                        $ncs->song1_title ? $ncs->song1_title :  '',
                        $ncs->song1_composer ? $ncs->song1_composer :  ''
                    );

                    continue;
                }

                if (strpos($fullText, '{{song_2}}') !== false) {
                    $this->replaceSong(
                        $paragraph,
                        '{{song_2}}',
                        $ncs->song2_title ? $ncs->song2_title : '',
                        $ncs->song2_composer ? $ncs->song2_composer :  ''
                    );

                    continue;
                }

                $fullText = str_replace(
                    '{{noncompe_name}}',
                    $ncs->evfestival_desc ? $ncs->evfestival_desc : ' ',
                    $fullText
                );

                if (strpos($fullText, '{{choir_name}}') !== false) {

                    $paragraph->getAlignment()
                        ->setVertical(
                            \PhpOffice\PhpPresentation\Style\Alignment::VERTICAL_BOTTOM
                        );

                    $fullText = str_replace(
                        '{{choir_name}}',
                        $ncs->participant_name ?? '',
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
                    $ncs->from ?? '',
                    $fullText
                );

                $song1 = $ncs->song1_title ?? '';

                if (!empty($ncs->song1_composer)) {
                    $song1 .= ', ' . $ncs->song1_composer;
                } else {
                    $song1;
                }

                $fullText = str_replace(
                    '{{song_1}}',
                    $song1,
                    $fullText
                );

                $song2 = $ncs->song2_title ?? '';

                if (!empty($ncs->song2_composer)) {
                    $song2 .= ', ' . $ncs->song2_composer;
                } else {
                    $song2;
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
                ->setColor(new Color('FFFFFFFF'))
                ->setBold(true);

            // Composer - NORMAL
            if ($composer) {
                $composerRun = $paragraph->createTextRun(', ' . $composer);
                $composerRun->getFont()
                    ->setName($originalFont->getName())
                    ->setSize($fontSize)
                    ->setColor(new Color('FFFFFFFF'))
                    ->setBold(false);
            }
        }
    }
}
