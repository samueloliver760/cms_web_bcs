<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Provinces;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Monolog\Logger;
use PhpOffice\PhpPresentation\IOFactory;
use Yajra\DataTables\Facades\DataTables;
use PhpOffice\PhpPresentation\Slide\Background\Image;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpPresentation\Slide\Animation;
use PhpOffice\PhpPresentation\Style\Color;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use PhpOffice\PhpPresentation\Style\Alignment;

class AwardingController extends Controller
{
    public function index()
    {
        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['round_types'] = DB::table('round_types')
            ->select('*')
            ->where('round_types.roundtype_id', '!=', 'RT-0002')
            ->get();

        $files = Storage::disk('public')->files('templete');

        $fileNames = array_map(function ($file) {
            return basename($file);
        }, array_filter($files, function ($fl) {
            return stripos(basename($fl), 'Awarding') !== false;
        }));

        $baseScreen = Storage::disk('public')->files('image');

        $baseNames = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Header') !== false;
        }));

        $goldBG = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Gold') !== false;
        }));

        $silverBG = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Silver') !== false;
        }));

        $bronzeBG = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Bronze') !== false;
        }));

        $successfulBG = array_map(function ($img) {
            return basename($img);
        }, array_filter($baseScreen, function ($ig) {
            return stripos(basename($ig), 'Successful') !== false;
        }));

        return view('view_data.awarding.index', $data, compact('fileNames', 'baseNames', 'goldBG', 'silverBG', 'bronzeBG', 'successfulBG'));
    }

    public function datatable(Request $request)
    {
        $awarding = DB::table('participant_categories')
            ->select(
                'competitions.competition_slug',
                'participant_categories.register_id',
                'participants.participant_name',
                'c1.conductor_name AS conductor1',
                'c2.conductor_name AS conductor2',
                'countries.country_name',
                'provinces.province_name',
                'cities.city_name',
                'competition_types.comtype_name',
                'round_types.roundtype_name',
                'round_types.roundtype_id',
                'categories.category_name',
                'scores.final_score',
                'medals.medal_name',
                'scores.is_woc',
                'scores.is_coc',
            )
            ->selectRaw("ROW_NUMBER() OVER (PARTITION BY categories.category_name, round_types.roundtype_name, competitions.competition_slug ORDER BY scores.final_score ASC) AS participant_order")
            ->leftJoin('category_competitions', function ($join) {
                $join->on(
                    'participant_categories.competition_id',
                    '=',
                    'category_competitions.competition_id'
                )
                    ->on(
                        'participant_categories.category_id',
                        '=',
                        'category_competitions.category_id'
                    )
                    ->on(
                        'participant_categories.roundtype_id',
                        '=',
                        'category_competitions.roundtype_id'
                    );
            })

            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('scores', 'participant_categories.parcat_id', 'scores.parcat_id')
            ->join('medals', 'scores.medal_id', 'medals.medal_id')
            ->join('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->join('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->where('participant_categories.is_active', true)
            ->where('round_types.roundtype_id', '!=', 'RT-0002')
            ->orderBy('category_competitions.awarding_order', 'asc');


        if ($request->filter_comp) {
            $awarding
                ->where('participant_categories.competition_id', $request->filter_comp);
        }

        Log::info($request->filter_session);

        if ($request->filled('filter_session')) {
            $awarding->whereIn('participant_categories.schedule_id', (array) $request->filter_session);
        }


        if ($request->filter_roundtype) {
            $awarding
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_roundtype) {
            $awarding
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_comptype == 'Solo') {
            $awarding
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '=', 'CT-0002');
        }

        if ($request->filter_comp && $request->filter_comptype == 'Choir') {
            $awarding
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', '!=', 'CT-0002');
        }

        if ($request->filter_comptype == 'Solo') {
            $awarding
                ->where('competition_types.comptype_id', '=', 'CT-0002');
        }

        if ($request->filter_comptype == 'Choir') {
            $awarding
                ->where('competition_types.comptype_id', '!=', 'CT-0002');
        }

        return DataTables::of($awarding)
            ->make(true);
    }

    public function convert(Request $request)
    {
        ini_set('max_execution_time', 600);
        set_time_limit(600);

        ini_set('memory_limit', '2048M');


        $awarding = DB::table('participant_categories')
            ->select(
                'competitions.competition_slug',
                'participant_categories.register_id',
                'participants.participant_name',
                'c1.conductor_name AS conductor1',
                'c2.conductor_name AS conductor2',
                'countries.country_name',
                'provinces.province_name',
                'cities.city_name',
                'competition_types.comtype_name',
                'round_types.roundtype_id',
                'competition_types.comptype_id',
                'round_types.roundtype_name',
                'categories.category_name',
                'scores.final_score',
                'medals.medal_name',
                'scores.is_woc',
                'scores.is_coc',
                'participant_categories.is_to_grandprix',
                'participant_categories.is_to_championship'
            )
            ->selectRaw("CASE WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NOT NULL THEN CONCAT(c1.conductor_name, ' / ', c2.conductor_name)
                         WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NULL THEN c1.conductor_name 
                        ELSE NULL END AS conductor")
            ->selectRaw("CASE WHEN cities.province_id IS NULL AND cities.city_id IS NOT NULL AND cities.country_id IS NOT NULL THEN concat(cities.city_name, ' - ', countries.country_name)
                        WHEN cities.province_id IS NULL AND cities.country_id IS NULL AND cities.city_id IS NOT NULL THEN cities.city_name
                        ELSE concat(cities.city_name, ', ' , provinces.province_name, ' - ',countries.country_name) END AS from")
            ->selectRaw("ROW_NUMBER() OVER (PARTITION BY categories.category_name, round_types.roundtype_name, competitions.competition_slug ORDER BY scores.final_score ASC) AS participant_order")
            ->leftJoin('category_competitions', function ($join) {
                $join->on(
                    'participant_categories.competition_id',
                    '=',
                    'category_competitions.competition_id'
                )
                    ->on(
                        'participant_categories.category_id',
                        '=',
                        'category_competitions.category_id'
                    )
                    ->on(
                        'participant_categories.roundtype_id',
                        '=',
                        'category_competitions.roundtype_id'
                    );
            })

            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('scores', 'participant_categories.parcat_id', 'scores.parcat_id')
            ->join('medals', 'scores.medal_id', 'medals.medal_id')
            ->join('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->join('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->where('participant_categories.is_active', true)
            ->where('round_types.roundtype_id', '!=', 'RT-0002')
            ->orderBy('category_competitions.awarding_order', 'asc')
            ->orderBy('scores.final_score', 'asc');


        if ($request->filter_comp) {
            $awarding
                ->where('participant_categories.competition_id', $request->filter_comp);
        }

        $fileName = $request->input('file_dropdown');
        $base = $request->input('selected_base');
        $gold = $request->input('gold_bg');
        $silver = $request->input('silver_bg');
        $bronze = $request->input('bronze_bg');
        $successful = $request->input('successful_bg');

        $award = $awarding->get();

        $manager = new ImageManager(new Driver());

        $compressBackground = function ($filename) use ($manager) {
            $sourcePath = storage_path('app/public/image/' . $filename);

            $outputDir = storage_path('app/public/image_comporess');

            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            $outputPath = $outputDir . DIRECTORY_SEPARATOR . pathinfo($filename, PATHINFO_FILENAME) . '.jpg';

            if (!file_exists($outputPath)) {
                $image = $manager->decodePath($sourcePath);

                $image->encode(new \Intervention\Image\Encoders\JpegEncoder(quality: 40))->save($outputPath);
            }

            return $outputPath;
        };

        $backgrounds = [];

        foreach (array_unique([$base, $gold, $silver, $bronze, $successful]) as $filename) {
            if ($filename) {
                $backgrounds[$filename] = $compressBackground($filename);
            }
        }

        $templateMedal = storage_path('app/public/templete/' . $fileName);

        $file_name = explode(' ', $fileName, 5);
        $firstTwoWord = $file_name[0] . ' ' . $file_name[1];

        if ($firstTwoWord == 'Templete Medali') {
            $presentation = IOFactory::load($templateMedal);
            $headerTemplateSlide = $presentation->getSlide(0);
            $goldMedalTemplateSlide = $presentation->getSlide(1);
            $silverMedalTemplateSlide = $presentation->getSlide(2);
            $bronzeMedalTemplateSlide = $presentation->getSlide(3);
            $successfulMedalTemplateSlide = $presentation->getSlide(4);

            foreach ($award as $awd) {

                if ($awd->participant_order == "1") {
                    $headerSlide = $presentation->createSlide();

                    $comporessedPath = $backgrounds[$base];

                    $awardingBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                    $awardingBg->setPath($comporessedPath);
                    $headerSlide->setBackground($awardingBg);

                    $templateShapes = $headerTemplateSlide->getShapeCollection();
                    foreach ($templateShapes as $shape) {
                        $clonedShape = unserialize(serialize($shape));
                        $clonedShape->setContainer(null, true); // Lepas dari container lama
                        $headerSlide->addShape($clonedShape);
                    }

                    $this->fillCategoryHeaderSlide(
                        $headerSlide,
                        $awd
                    );
                }

                if (strtok($awd->medal_name, " ") == 'Gold') {
                    $awardingSlide = $presentation->createSlide();
                    $comporessedPath = $backgrounds[$gold];

                    $awardingBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                    $awardingBg->setPath($comporessedPath);
                    $awardingSlide->setBackground($awardingBg);

                    $getShapeText = function ($shape) {
                        $text = '';
                        if ($shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                            foreach ($shape->getParagraphs() as $paragraph) {
                                foreach ($paragraph->getRichTextElements() as $element) {
                                    if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                                        $text .= $element->getText();
                                    }
                                }
                            }
                        }
                        return $text;
                    };

                    $animatedShapes = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];

                    $templateShapes = $goldMedalTemplateSlide->getShapeCollection();

                    foreach ($templateShapes as $shape) {
                        $clonedShape = unserialize(serialize($shape));
                        $clonedShape->setContainer(null, true); // Lepas dari container lama
                        $awardingSlide->addShape($clonedShape);

                        $text = $getShapeText($clonedShape);

                        if (stripos($text, 'WITH FINAL SCORE') !== false) {
                            $animatedShapes[1][] = $clonedShape;
                        } elseif (stripos($text, '{{final_score}}') !== false) {
                            $animatedShapes[2][] = $clonedShape;
                        } elseif (stripos($text, '{{medal}}') !== false) {
                            $animatedShapes[3][] = $clonedShape;
                        } elseif (stripos($text, '{{woc}}') !== false) {
                            $animatedShapes[4][] = $clonedShape;
                        } elseif (stripos($text, '{{choir_name}}') !== false || stripos($text, '{{from}}') !== false || stripos($text, '{{conductor}}') !== false) {
                            $animatedShapes[5][] = $clonedShape;
                        }
                    }

                    for ($i = 1; $i <= 5; $i++) {
                        if (!empty($animatedShapes[$i])) {
                            $animation = new \PhpOffice\PhpPresentation\Slide\Animation();

                            foreach ($animatedShapes[$i] as $s) {
                                $animation->addShape($s);
                            }

                            $awardingSlide->addAnimation($animation);
                        }
                    }
                } else if (strtok($awd->medal_name, " ") == 'Silver') {
                    $awardingSlide = $presentation->createSlide();
                    $comporessedPath = $backgrounds[$silver];

                    $awardingBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                    $awardingBg->setPath($comporessedPath);
                    $awardingSlide->setBackground($awardingBg);

                    $getShapeText = function ($shape) {
                        $text = '';
                        if ($shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                            foreach ($shape->getParagraphs() as $paragraph) {
                                foreach ($paragraph->getRichTextElements() as $element) {
                                    if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                                        $text .= $element->getText();
                                    }
                                }
                            }
                        }
                        return $text;
                    };

                    $animatedShapes = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];

                    $templateShapes = $silverMedalTemplateSlide->getShapeCollection();

                    foreach ($templateShapes as $shape) {
                        $clonedShape = unserialize(serialize($shape));
                        $clonedShape->setContainer(null, true); // Lepas dari container lama
                        $awardingSlide->addShape($clonedShape);

                        $text = $getShapeText($clonedShape);

                        if (stripos($text, 'WITH FINAL SCORE') !== false) {
                            $animatedShapes[1][] = $clonedShape;
                        } elseif (stripos($text, '{{final_score}}') !== false) {
                            $animatedShapes[2][] = $clonedShape;
                        } elseif (stripos($text, '{{medal}}') !== false) {
                            $animatedShapes[3][] = $clonedShape;
                        } elseif (stripos($text, '{{woc}}') !== false) {
                            $animatedShapes[4][] = $clonedShape;
                        } elseif (stripos($text, '{{choir_name}}') !== false || stripos($text, '{{from}}') !== false || stripos($text, '{{conductor}}') !== false) {
                            $animatedShapes[5][] = $clonedShape;
                        }
                    }

                    for ($i = 1; $i <= 5; $i++) {
                        if (!empty($animatedShapes[$i])) {
                            $animation = new \PhpOffice\PhpPresentation\Slide\Animation();

                            foreach ($animatedShapes[$i] as $s) {
                                $animation->addShape($s);
                            }

                            $awardingSlide->addAnimation($animation);
                        }
                    }
                } else if (strtok($awd->medal_name, " ") == 'Bronze') {
                    $awardingSlide = $presentation->createSlide();
                    $comporessedPath = $backgrounds[$bronze];

                    $awardingBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                    $awardingBg->setPath($comporessedPath);
                    $awardingSlide->setBackground($awardingBg);

                    $getShapeText = function ($shape) {
                        $text = '';
                        if ($shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                            foreach ($shape->getParagraphs() as $paragraph) {
                                foreach ($paragraph->getRichTextElements() as $element) {
                                    if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                                        $text .= $element->getText();
                                    }
                                }
                            }
                        }
                        return $text;
                    };

                    $animatedShapes = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];

                    $templateShapes = $bronzeMedalTemplateSlide->getShapeCollection();

                    foreach ($templateShapes as $shape) {
                        $clonedShape = unserialize(serialize($shape));
                        $clonedShape->setContainer(null, true); // Lepas dari container lama
                        $awardingSlide->addShape($clonedShape);

                        $text = $getShapeText($clonedShape);

                        if (stripos($text, 'WITH FINAL SCORE') !== false) {
                            $animatedShapes[1][] = $clonedShape;
                        } elseif (stripos($text, '{{final_score}}') !== false) {
                            $animatedShapes[2][] = $clonedShape;
                        } elseif (stripos($text, '{{medal}}') !== false) {
                            $animatedShapes[3][] = $clonedShape;
                        } elseif (stripos($text, '{{woc}}') !== false) {
                            $animatedShapes[4][] = $clonedShape;
                        } elseif (stripos($text, '{{choir_name}}') !== false || stripos($text, '{{from}}') !== false || stripos($text, '{{conductor}}') !== false) {
                            $animatedShapes[5][] = $clonedShape;
                        }
                    }

                    for ($i = 1; $i <= 5; $i++) {
                        if (!empty($animatedShapes[$i])) {
                            $animation = new \PhpOffice\PhpPresentation\Slide\Animation();

                            foreach ($animatedShapes[$i] as $s) {
                                $animation->addShape($s);
                            }

                            $awardingSlide->addAnimation($animation);
                        }
                    }
                } else {
                    $awardingSlide = $presentation->createSlide();

                    $comporessedPath = $backgrounds[$successful];

                    $awardingBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                    $awardingBg->setPath($comporessedPath);
                    $awardingSlide->setBackground($awardingBg);

                    $getShapeText = function ($shape) {
                        $text = '';
                        if ($shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                            foreach ($shape->getParagraphs() as $paragraph) {
                                foreach ($paragraph->getRichTextElements() as $element) {
                                    if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                                        $text .= $element->getText();
                                    }
                                }
                            }
                        }
                        return $text;
                    };

                    $animatedShapes = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];

                    $templateShapes = $successfulMedalTemplateSlide->getShapeCollection();

                    foreach ($templateShapes as $shape) {
                        $clonedShape = unserialize(serialize($shape));
                        $clonedShape->setContainer(null, true); // Lepas dari container lama
                        $awardingSlide->addShape($clonedShape);

                        $text = $getShapeText($clonedShape);

                        if (stripos($text, 'WITH FINAL SCORE') !== false) {
                            $animatedShapes[1][] = $clonedShape;
                        } elseif (stripos($text, '{{final_score}}') !== false) {
                            $animatedShapes[2][] = $clonedShape;
                        } elseif (stripos($text, '{{medal}}') !== false) {
                            $animatedShapes[3][] = $clonedShape;
                        } elseif (stripos($text, '{{woc}}') !== false) {
                            $animatedShapes[4][] = $clonedShape;
                        } elseif (stripos($text, '{{choir_name}}') !== false || stripos($text, '{{from}}') !== false || stripos($text, '{{conductor}}') !== false) {
                            $animatedShapes[5][] = $clonedShape;
                        }
                    }

                    for ($i = 1; $i <= 5; $i++) {
                        if (!empty($animatedShapes[$i])) {
                            $animation = new \PhpOffice\PhpPresentation\Slide\Animation();

                            foreach ($animatedShapes[$i] as $s) {
                                $animation->addShape($s);
                            }

                            $awardingSlide->addAnimation($animation);
                        }
                    }
                }

                $this->fillAwardingSlide($awardingSlide, $awd);

                $this->fillAwardingSlide(
                    $awardingSlide,
                    $awd
                );
            }
        } else {
            $presentation = IOFactory::load($templateMedal);
            $headerTemplateSlide = $presentation->getSlide(0);
            $awardingTemplateSlide = $presentation->getSlide(1);

            $headerShapes = $headerTemplateSlide->getShapeCollection();
            $awardingShapes = $awardingTemplateSlide->getShapeCollection();

            $bgPath = storage_path('app/public/image/' . $base);

            $manager = new ImageManager(new Driver());
            $image = $manager->decodePath($bgPath);

            $comporessedPath = storage_path(
                'app/public/image_compress' .
                    pathinfo($base, PATHINFO_FILENAME) . '.jpg'
            );

            $encoded = $image->encodeUsingFormat(
                Format::JPEG,
                quality: 40
            );

            $encoded->save($comporessedPath);

            $baseBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
            $baseBg->setPath($comporessedPath);

            foreach ($award as $awd) {

                if ($awd->participant_order == "1") {
                    $headerSlide = $presentation->createSlide();

                    $headerSlide->setBackground(clone $baseBg);

                    foreach ($headerShapes as $shape) {
                        $clonedShape = unserialize(serialize($shape));
                        $clonedShape->setContainer(null, true); // Lepas dari container lama
                        $headerSlide->addShape($clonedShape);
                    }

                    $this->fillCategoryHeaderSlide($headerSlide, $awd);
                }

                $awardingSlide = $presentation->createSlide();
                $awardingBg = new \PhpOffice\PhpPresentation\Slide\Background\Image();
                $awardingBg->setPath($comporessedPath);
                $awardingSlide->setBackground($awardingBg);

                $getShapeText = function ($shape) {
                    $text = '';
                    if ($shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                        foreach ($shape->getParagraphs() as $paragraph) {
                            foreach ($paragraph->getRichTextElements() as $element) {
                                if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                                    $text .= $element->getText();
                                }
                            }
                        }
                    }
                    return $text;
                };

                $animatedShapes = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];
                $templateShapes = $awardingTemplateSlide->getShapeCollection();

                foreach ($templateShapes as $shape) {
                    $clonedShape = unserialize(serialize($shape));
                    $clonedShape->setContainer(null, true);
                    $awardingSlide->addShape($clonedShape);
                }

                $this->fillAwardingSlide($awardingSlide, $awd);
            }
        }

        $filename = 'Awarding ' . $award->first()->competition_slug . '.pptx';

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

    private function fillAwardingSlide($slide, $awd)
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

                    foreach ($runs as $run) {
                        $run->setText('');
                    }

                    $runs[0]->setText(
                        $awd->conductor ? 'Conducted by ' : ''
                    );

                    if ($awd->conductor) {

                        $originalFont = $runs[0]->getFont();

                        $boldRun = $paragraph->createTextRun($awd->conductor);

                        $boldRun->getFont()
                            ->setName($originalFont->getName())
                            ->setSize($originalFont->getSize())
                            ->setBold(true)
                            ->setItalic($originalFont->isItalic())
                            ->setUnderline($originalFont->getUnderline());
                    }

                    continue;
                }

                if ($awd->roundtype_id == 'RT-0003') {
                    $fullText = str_replace(
                        '{{comp_type}}',
                        "CHOIR " . strtoupper($awd->roundtype_name)  ?? '',
                        $fullText
                    );
                } else {
                    $fullText = str_replace(
                        '{{comp_type}}',
                        strtoupper($awd->comtype_name) ?? '',
                        $fullText
                    );
                }

                $fullText = str_replace(
                    '{{category}}',
                    $awd->category_name ?? '',
                    $fullText
                );

                if (strpos($fullText, '{{choir_name}}') !== false) {

                    $paragraph->getAlignment()
                        ->setVertical(
                            \PhpOffice\PhpPresentation\Style\Alignment::VERTICAL_BOTTOM
                        );

                    $fullText = str_replace(
                        '{{choir_name}}',
                        $awd->participant_name ?? '',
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
                    $awd->from ?? '',
                    $fullText
                );

                $fullText = str_replace(
                    '{{final_score}}',
                    $awd->final_score ?? '',
                    $fullText
                );

                $fullText = str_replace(
                    '{{medal}}',
                    $awd->medal_name ?? '',
                    $fullText
                );

                if (substr($awd->competition_slug, 0, 4) == 'BICF') {
                    if ($awd->roundtype_id == 'RT-0003') {
                        $fullText = str_replace(
                            '{{woc}}',
                            $awd->is_coc == 'TRUE' ? 'Champion of Category' : '',
                            $fullText
                        );
                    } else {
                        $fullText = str_replace(
                            '{{woc}}',
                            $awd->is_woc == 'TRUE' ? 'Winner of Category' : '',
                            $fullText
                        );
                    }
                } else {
                    $fullText = str_replace(
                        '{{woc}}',
                        $awd->is_woc == 'TRUE' ? 'Winner of Category' : '',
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

    private function fillCategoryHeaderSlide($slide, $awd)
    {
        foreach ($slide->getShapeCollection() as $shape) {

            if (!$shape instanceof \PhpOffice\PhpPresentation\Shape\RichText) {
                continue;
            }

            foreach ($shape->getParagraphs() as $paragraph) {

                $elements = $paragraph->getRichTextElements();

                $runs = [];
                $fullText = '';

                // Combine all runs
                foreach ($elements as $element) {

                    if ($element instanceof \PhpOffice\PhpPresentation\Shape\RichText\Run) {
                        $runs[] = $element;
                        $fullText .= $element->getText();
                    }
                }

                if (empty($runs)) {
                    continue;
                }

                // Replace placeholders in the combined text
                $fullText = str_replace(
                    '{{category}}',
                    $awd->category_name ?? '',
                    $fullText
                );

                if ($awd->roundtype_id == 'RT-0003') {
                    $fullText = str_replace(
                        '{{comp_type}}',
                        "Choir " . $awd->roundtype_name ?? '',
                        $fullText
                    );
                } else {
                    $fullText = str_replace(
                        '{{comp_type}}',
                        $awd->comtype_name ?? '',
                        $fullText
                    );
                }


                // Put everything into the first run
                $runs[0]->setText($fullText);

                // Clear remaining runs
                for ($i = 1; $i < count($runs); $i++) {
                    $runs[$i]->setText('');
                }
            }
        }
    }

    public function getSessionListForAwarding($competition_id)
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
}
