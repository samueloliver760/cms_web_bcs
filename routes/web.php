<?php

use App\Http\Controllers\AwardController;
use App\Http\Controllers\AwardingController;
use App\Http\Controllers\CategoryCompetitionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CeremonyController;
use App\Http\Controllers\CeremonySlideController;
use App\Http\Controllers\CeremonySlideSongController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\CompetitionTypeController;
use App\Http\Controllers\CompetitionVenueController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\EducationProgramController;
use App\Http\Controllers\EventEduproController;
use App\Http\Controllers\EventEduproParticipantController;
use App\Http\Controllers\EventFestivalController;
use App\Http\Controllers\EventScheduleController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\GenerateNCController;
use App\Http\Controllers\JuryCompetitionController;
use App\Http\Controllers\JuryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MedalController;
use App\Http\Controllers\NonCompetitionController;
use App\Http\Controllers\ParCatListController;
use App\Http\Controllers\ParticipantCategoryController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PerformanceOrderController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoundTypeController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\SpecialAwardController;
use App\Http\Controllers\UnparScholarshipController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenueController;
use App\Imports\ConductorImport;
use App\Imports\EduproParticipantImport;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Round;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Psy\Readline\Hoa\Event;

/* Login */

Route::middleware(['guest'])->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        return view('dashboard');
    })->name('home');
    Route::get('/logout', [LoginController::class, 'logout']);
});

Route::get('/performance_order', [PerformanceOrderController::class, 'index']);
Route::post('/performance_order/move-order', [PerformanceOrderController::class, 'moveOrder'])
    ->name('performance-order.move-order');

Route::get('/awarding', [AwardingController::class, 'index']);
Route::get('/parcat_list', [ParCatListController::class, 'index']);
Route::get('/awarding', [AwardingController::class, 'index']);
Route::get('/ceremony', [CeremonyController::class, 'index']);
Route::get('/generate_noncompe', [GenerateNCController::class, 'index']);

// Country
Route::resource('/country', CountryController::class);
Route::post('/country', [CountryController::class, 'store']);
Route::get('/download_countrytemplete', function () {
    $lastCountryID = DB::table('countries')->latest('country_id')->first();
    $lastCountryIDNumber = (int) substr($lastCountryID->country_id, 4);
    $nextCountryIDnumber = $lastCountryIDNumber + 1;
    $countryID = 'CO-' . str_pad($nextCountryIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($countryID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'country_id');
            $sheet->setCellValue('B1', 'country_name');
            $sheet->setCellValue('C1', 'country_flag');
            $sheet->setCellValue('D1', 'country_code');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $countryID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'country_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('country_data_download.template');

Route::post('/country/import', [CountryController::class, 'import'])->name('country.import');

// Province
Route::resource('/province', ProvinceController::class);
Route::post('/province', [ProvinceController::class, 'store']);
Route::get('/download_province_templete', function () {
    $lastProvinceID = DB::table('provinces')->latest('province_id')->first();
    $lastProvinceIDNumber = (int) substr($lastProvinceID->province_id, 4);
    $nextProvinceIDnumber = $lastProvinceIDNumber + 1;
    $provinceID = 'PO-' . str_pad($nextProvinceIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($provinceID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'province_id');
            $sheet->setCellValue('B1', 'country_id');
            $sheet->setCellValue('C1', 'province_name');
            $sheet->setCellValue('D1', 'created_at');
            $sheet->setCellValue('E1', 'updated_at');

            $sheet->setCellValue('A2', $provinceID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'province_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('province_data_download.template');

Route::post('/province/import', [ProvinceController::class, 'import'])->name('province.import');


// City
Route::resource('/city', CityController::class);
Route::post('/city', [CityController::class, 'store']);
Route::get('/download_city_templete', function () {
    $lastCityID = DB::table('cities')->latest('city_id')->first();
    $lastCityIDNumber = (int) substr($lastCityID->city_id, 4);
    $nextCityIDnumber = $lastCityIDNumber + 1;
    $cityID = 'CI-' . str_pad($nextCityIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($cityID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'city_id');
            $sheet->setCellValue('B1', 'province_id');
            $sheet->setCellValue('C1', 'country_id');
            $sheet->setCellValue('D1', 'city_name');
            $sheet->setCellValue('E1', 'city_type');
            $sheet->setCellValue('F1', 'created_at');
            $sheet->setCellValue('G1', 'updated_at');

            $sheet->setCellValue('A2', $cityID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'city_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('city_data_download.template');

Route::post('/city/import', [CityController::class, 'import'])->name('city.import');

// Competition 
Route::resource('/competition', CompetitionController::class);
Route::post('/competition', [CompetitionController::class, 'store']);
Route::get('/download_competition_templete', function () {
    $lastCompetitionID = DB::table('competitions')->latest('competition_id')->first();
    $lastCompetitionIDNumber = (int) substr($lastCompetitionID->competition_id, 4);
    $nextCompetitionIDnumber = $lastCompetitionIDNumber + 1;
    $competitionID = 'CP-' . str_pad($nextCompetitionIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($competitionID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'competition_id');
            $sheet->setCellValue('B1', 'competition_fullname');
            $sheet->setCellValue('C1', 'competition_slug');
            $sheet->setCellValue('D1', 'competition_year');
            $sheet->setCellValue('E1', 'competition_start');
            $sheet->setCellValue('F1', 'competition_end');
            $sheet->setCellValue('G1', 'is_finished');
            $sheet->setCellValue('H1', 'competition_website');
            $sheet->setCellValue('I1', 'is_active');
            $sheet->setCellValue('J1', 'created_at');
            $sheet->setCellValue('K1', 'updated_at');

            $sheet->setCellValue('A2', $competitionID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'competition_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('competition_data_download.template');

Route::post('/competition/import', [CompetitionController::class, 'import'])->name('competition.import');


// Competition Type
Route::resource('/competition_type', CompetitionTypeController::class);
Route::post('/competition_type', [CompetitionTypeController::class, 'store']);
Route::get('/download_comptypetemplete', function () {
    $lastComptypeID = DB::table('competition_types')->latest('comptype_id')->first();
    $lastCompTypeIDNumber = (int) substr($lastComptypeID->comptype_id, 4);
    $nextCompTypeIDnumber = $lastCompTypeIDNumber + 1;
    $comptypeID = 'CT-' . str_pad($nextCompTypeIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($comptypeID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'comptype_id');
            $sheet->setCellValue('B1', 'comtype_name');
            $sheet->setCellValue('C1', 'is_grandprix');
            $sheet->setCellValue('D1', 'is_championship');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $comptypeID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'comptype_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('comptype_data_download.template');

Route::post('/comptype/import', [CompetitionTypeController::class, 'import'])->name('comptype.import');


// Round Type
Route::resource('/round_type', RoundTypeController::class);
Route::post('/round_type', [RoundTypeController::class, 'store']);
Route::get('/download_roundtypetemplete', function () {
    $lastRoundtypeID = DB::table('round_types')->latest('roundtype_id')->first();
    $lastRoundTypeIDNumber = (int) substr($lastRoundtypeID->roundtype_id, 4);
    $nextRoundTypeIDnumber = $lastRoundTypeIDNumber + 1;
    $roundtypeID = 'RT-' . str_pad($nextRoundTypeIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($roundtypeID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'roundtype_id');
            $sheet->setCellValue('B1', 'roundtype_name');
            $sheet->setCellValue('C1', 'created_at');
            $sheet->setCellValue('D1', 'updated_at');

            $sheet->setCellValue('A2', $roundtypeID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'roundtype_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('roundtype_data_download.template');

Route::post('/roundtype/import', [RoundTypeController::class, 'import'])->name('roundtype.import');

// Category
Route::resource('/category', CategoryController::class);
Route::post('/category', [CategoryController::class, 'store']);
Route::get('/download_categorytemplete', function () {
    $lastCategoryID = DB::table('categories')->latest('category_id')->first();
    $lastCategoryIDNumber = (int) substr($lastCategoryID->category_id, 4);
    $nextCategoryIDnumber = $lastCategoryIDNumber + 1;
    $categoryID = 'CY-' . str_pad($nextCategoryIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($categoryID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'category_id');
            $sheet->setCellValue('B1', 'comptype_id');
            $sheet->setCellValue('C1', 'category_name');
            $sheet->setCellValue('D1', 'description');
            $sheet->setCellValue('E1', 'alternative_desc');
            $sheet->setCellValue('F1', 'category_code');
            $sheet->setCellValue('G1', 'table_code');
            $sheet->setCellValue('H1', 'created_at');
            $sheet->setCellValue('I1', 'updated_at');

            $sheet->setCellValue('A2', $categoryID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'category_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('category_data_download.template');

Route::post('/category/import', [CategoryController::class, 'import'])->name('category.import');


// Participant
Route::resource('/participant', ParticipantController::class);
Route::post('/participant', [ParticipantController::class, 'store']);
Route::get('/participant/{participant_id}/history', [ParticipantController::class, 'history']);
Route::get('/download_participanttemplete', function () {
    $lastParticipantID = DB::table('participants')->latest('participant_id')->first();
    $lastParticipantIDNumber = (int) substr($lastParticipantID->participant_id, 4);
    $nextParticipantIDnumber = $lastParticipantIDNumber + 1;
    $participantID = 'PT-' . str_pad($nextParticipantIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($participantID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'participant_id');
            $sheet->setCellValue('B1', 'participant_name');
            $sheet->setCellValue('C1', 'city_id');
            $sheet->setCellValue('D1', 'created_at');
            $sheet->setCellValue('E1', 'updated_at');

            $sheet->setCellValue('A2', $participantID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'participant_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('participantdata_download.template');

Route::post('/participant/import', [ParticipantController::class, 'import'])->name('participant.import');

// Conductor
Route::resource('/conductor', ConductorController::class);
Route::post('/conductor', [ConductorController::class, 'store']);
Route::get('/download_conductortemplete', function () {
    $lastConductorID = DB::table('conductors')->latest('conductor_id')->first();
    $lastConductorIDNumber = (int) substr($lastConductorID->conductor_id, 4);
    $nextConductorIDnumber = $lastConductorIDNumber + 1;
    $conductorID = 'CD-' . str_pad($nextConductorIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($conductorID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'conductor_id');
            $sheet->setCellValue('B1', 'conductor_name');
            $sheet->setCellValue('C1', 'created_at');
            $sheet->setCellValue('D1', 'updated_at');

            $sheet->setCellValue('A2', $conductorID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'conductor_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('conductordata_download.template');

Route::post('/conductor/import', [ConductorController::class, 'import'])->name('conductor.import');

// Song
Route::resource('/song', SongController::class);
Route::post('/song', [SongController::class, 'store']);
Route::get('/download_songtemplete', function () {
    $lastSongID = DB::table('songs')->latest('song_id')->first();

    $lastNumber = explode('-', $lastSongID->song_id);
    $nextnumber = (int)$lastNumber[1] + 1;
    $songId = 'SO-' . $nextnumber;

    return response()
        ->streamDownload(function () use ($songId) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'song_id');
            $sheet->setCellValue('B1', 'parcat_id');
            $sheet->setCellValue('C1', 'song1_title');
            $sheet->setCellValue('D1', 'song1_composer');
            $sheet->setCellValue('E1', 'song2_title');
            $sheet->setCellValue('F1', 'song2_composer');
            $sheet->setCellValue('G1', 'created_at');
            $sheet->setCellValue('H1', 'updated_at');


            $sheet->setCellValue('A2', $songId);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'song_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('songdata_download.template');

Route::post('/song/import', [SongController::class, 'import'])->name('song.import');


// Medal
Route::resource('/medal', MedalController::class);
Route::post('/medal', [MedalController::class, 'store']);
Route::get('/download_medal_templete', function () {
    $lastMedalID = DB::table('medals')->latest('medal_id')->first();
    $lastMedalIDNumber = (int) substr($lastMedalID->medal_id, 4);
    $nextMedalIDnumber = $lastMedalIDNumber + 1;
    $medalID = 'MD-' . str_pad($nextMedalIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($medalID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'medal_id');
            $sheet->setCellValue('B1', 'medal_name');
            $sheet->setCellValue('C1', 'score_format');
            $sheet->setCellValue('D1', 'score_lower');
            $sheet->setCellValue('E1', 'score_higher');
            $sheet->setCellValue('F1', 'created_at');
            $sheet->setCellValue('G1', 'updated_at');

            $sheet->setCellValue('A2', $medalID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'medal_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('medal_data_download.template');

Route::post('/medal/import', [MedalController::class, 'import'])->name('medal.import');

// Jury
Route::resource('/jury', JuryController::class);
Route::post('/jury', [JuryController::class, 'store']);
Route::get('/download_jury_templete', function () {
    $lastJuryID = DB::table('juries')->latest('jury_id')->first();
    $lastJuryIDNumber = (int) substr($lastJuryID->jury_id, 4);
    $nextJuryIDnumber = $lastJuryIDNumber + 1;
    $juryID = 'JR-' . str_pad($nextJuryIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($juryID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'jury_id');
            $sheet->setCellValue('B1', 'jury_name');
            $sheet->setCellValue('C1', 'country_id');
            $sheet->setCellValue('D1', 'jury_photo');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $juryID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'jury_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('jury_data_download.template');

Route::post('/jury/import', [JuryController::class, 'import'])->name('jury.import');


// Jury Competition
Route::resource('/jury_competition', JuryCompetitionController::class);
Route::post('/jury_competition', [JuryCompetitionController::class, 'store']);
Route::get('/download_jury_competition_templete', function () {
    $lastJuryCompID = DB::table('jury_competitions')->latest('jury_comp_id')->first();
    $lastJuryCompIDNumber = (int) substr($lastJuryCompID->jury_comp_id, 4);
    $nextJuryCompIDnumber = $lastJuryCompIDNumber + 1;
    $juryCompID = 'JR-' . str_pad($nextJuryCompIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($juryCompID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'jury_comp_id');
            $sheet->setCellValue('B1', 'jury_id');
            $sheet->setCellValue('C1', 'competition_id');
            $sheet->setCellValue('D1', 'is_active');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $juryCompID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'jury_competition_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('jury_competition_data_download.template');

Route::post('/jury_competition/import', [JuryCompetitionController::class, 'import'])->name('jury_competition.import');

// Education Program
Route::resource('/education_program', EducationProgramController::class);
Route::post('/education_program', [EducationProgramController::class, 'store']);
Route::get('/download_eduprotemplete', function () {
    $lastID = DB::table('education_programs')->latest('edupro_id')->first();
    $lastNumber = (int) substr($lastID->edupro_id, 4);
    $nextnumber = $lastNumber + 1;
    $eduproId = 'EP-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($eduproId) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'edupro_id');
            $sheet->setCellValue('B1', 'edupro_name');
            $sheet->setCellValue('C1', 'edupro_desc');
            $sheet->setCellValue('D1', 'is_participant');
            $sheet->setCellValue('E1', 'is_public');
            $sheet->setCellValue('F1', 'created_at');
            $sheet->setCellValue('G1', 'updated_at');

            $sheet->setCellValue('A2', $eduproId);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'edupro_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('edupro_data_download.template');
Route::post('/edupro/import', [EducationProgramController::class, 'import'])->name('edupro.import');

// Event Education Program
Route::resource('/event_edupro', EventEduproController::class);
Route::post('/event_edupro', [EventEduproController::class, 'store']);

Route::get('/download_event_edupro_templete', function () {
    $lastEEPID = DB::table('event_edupros')->latest('evedupro_id')->first();
    $lastEEPIDNumber = (int) substr($lastEEPID->evedupro_id, 4);
    $nextEEPIDnumber = $lastEEPIDNumber + 1;
    $EEPID = 'EV-' . str_pad($nextEEPIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($EEPID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'evedupro_id');
            $sheet->setCellValue('B1', 'competition_id');
            $sheet->setCellValue('C1', 'edupro_id');
            $sheet->setCellValue('D1', 'edupro_date');
            $sheet->setCellValue('E1', 'edupro_time');
            $sheet->setCellValue('F1', 'evedupro_desc');
            $sheet->setCellValue('G1', 'edupro_venue');
            $sheet->setCellValue('H1', 'venue_room');
            $sheet->setCellValue('I1', 'is_active');
            $sheet->setCellValue('J1', 'created_at');
            $sheet->setCellValue('K1', 'updated_at');

            $sheet->setCellValue('A2', $EEPID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'event_edupro_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('event_edupro_data_download.template');

Route::post('/event_edupro/import', [EventEduproController::class, 'import'])->name('event_edupro.import');

// Score
Route::resource('/score', ScoreController::class);
Route::post('/score', [ScoreController::class, 'store']);


Route::get('/download_scoretemplete', function () {
    $lastID = DB::table('scores')->latest('score_id')->first();
    $lastNumber = (int) substr($lastID->score_id, 4);
    $nextnumber = $lastNumber + 1;
    $scoreId = 'SC-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($scoreId) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'score_id');
            $sheet->setCellValue('B1', 'parcat_id');
            $sheet->setCellValue('C1', 'medal_id');
            $sheet->setCellValue('D1', 'final_score');
            $sheet->setCellValue('E1', 'is_woc');
            $sheet->setCellValue('F1', 'is_coc');
            $sheet->setCellValue('G1', 'created_at');
            $sheet->setCellValue('H1', 'updated_at');


            $sheet->setCellValue('A2', $scoreId);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'score_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('scoredata_download.template');

Route::post('/score/import', [ScoreController::class, 'import'])->name('score.import');

// Event Schedule
Route::resource('/event_schedule', EventScheduleController::class);
Route::post('/event_schedule', [EventScheduleController::class, 'store']);
Route::get('/download_eventschedule_templete', function () {
    $lastID = DB::table('event_schedules')->latest('eventschedule_id')->first();
    $lastNumber = (int) substr($lastID->eventschedule_id, 4);
    $nextnumber = $lastNumber + 1;
    $eventScheduleID = 'ES-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($eventScheduleID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'eventschedule_id');
            $sheet->setCellValue('B1', 'schedule_name');
            $sheet->setCellValue('C1', 'schedule_desc');
            $sheet->setCellValue('D1', 'competition_id');
            $sheet->setCellValue('E1', 'venue_room');
            $sheet->setCellValue('F1', 'schedule_date');
            $sheet->setCellValue('G1', 'start_time');
            $sheet->setCellValue('H1', 'end_time');
            $sheet->setCellValue('I1', 'is_active');
            $sheet->setCellValue('J1', 'event_venue');
            $sheet->setCellValue('K1', 'schedule_type');
            $sheet->setCellValue('L1', 'created_at');
            $sheet->setCellValue('M1', 'updated_at');

            $sheet->setCellValue('A2', $eventScheduleID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'eventschedule_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('eventschedule_data_download.template');

Route::post('/eventschedule/import', [EventScheduleController::class, 'import'])->name('eventschedule.import');


// Award
Route::resource('/award', AwardController::class);
Route::post('/award', [AwardController::class, 'store']);
Route::get('/download_awardtemplete', function () {
    $lastAwardID = DB::table('awards')->latest('award_id')->first();
    $lastAwardIDNumber = (int) substr($lastAwardID->award_id, 4);
    $nextAwardIDnumber = $lastAwardIDNumber + 1;
    $awardID = 'AW-' . str_pad($nextAwardIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($awardID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'award_id');
            $sheet->setCellValue('B1', 'award_name');
            $sheet->setCellValue('C1', 'created_at');
            $sheet->setCellValue('D1', 'updated_at');

            $sheet->setCellValue('A2', $awardID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'award_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('award_data_download.template');

Route::post('/award/import', [AwardController::class, 'import'])->name('award.import');


// Special Award
Route::resource('/special_award', SpecialAwardController::class);
Route::post('/special_award', [SpecialAwardController::class, 'store']);
Route::get('/download_specialawardtemplete', function () {
    $lastSpecialAwardID = DB::table('special_awards')->latest('sa_id')->first();
    $lastSpecialAwardIDNumber = (int) substr($lastSpecialAwardID->sa_id, 4);
    $nextSpecialAwardIDnumber = $lastSpecialAwardIDNumber + 1;
    $specialAwardID = 'SA-' . str_pad($nextSpecialAwardIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($specialAwardID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'specialaward_id');
            $sheet->setCellValue('B1', 'specialaward_winner');
            $sheet->setCellValue('C1', 'competition_id');
            $sheet->setCellValue('D1', 'choir_name');
            $sheet->setCellValue('E1', 'award_id');
            $sheet->setCellValue('F1', 'created_at');
            $sheet->setCellValue('G1', 'updated_at');

            $sheet->setCellValue('A2', $specialAwardID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'special_award_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('special_award_data_download.template');

Route::post('/special_award/import', [SpecialAwardController::class, 'import'])->name('special_award.import');

// Category Competition
Route::resource('/category_competition', CategoryCompetitionController::class);
Route::post('/category_competition', [CategoryCompetitionController::class, 'store']);
Route::post('/category_competition/move-order', [CategoryCompetitionController::class, 'moveAwardingOrder'])
    ->name('category_competition.move-awarding-order');

Route::get('/download_catcomp_template', function () {
    $lastID = DB::table('category_competitions')->latest('catcomp_id')->first();
    $lastNumber = (int) substr($lastID->catcomp_id, 4);
    $nextnumber = $lastNumber + 1;
    $catcompId = 'CA-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($catcompId) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'catcomp_id');
            $sheet->setCellValue('B1', 'category_id');
            $sheet->setCellValue('C1', 'competition_id');
            $sheet->setCellValue('D1', 'awarding_order');
            $sheet->setCellValue('E1', 'roundtype_id');
            $sheet->setCellValue('F1', 'created_at');
            $sheet->setCellValue('G1', 'updated_at');


            $sheet->setCellValue('A2', $catcompId);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'category_competition_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('category_competition.download_template');
Route::post('/category_competition/import', [CategoryCompetitionController::class, 'import'])->name('category_competition.import');

// Festival
Route::resource('/festival', FestivalController::class);
Route::post('/festival', [FestivalController::class, 'store']);
Route::get('/download_festivaltemplete', function () {
    $lastID = DB::table('festivals')->latest('festival_id')->first();
    $lastNumber = (int) substr($lastID->festival_id, 4);
    $nextnumber = $lastNumber + 1;
    $festivalId = 'FV-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($festivalId) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'festival_id');
            $sheet->setCellValue('B1', 'festival_name');
            $sheet->setCellValue('C1', 'festival_desc');
            $sheet->setCellValue('D1', 'created_at');
            $sheet->setCellValue('E1', 'updated_at');

            $sheet->setCellValue('A2', $festivalId);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'festival_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('festival_data_download.template');
Route::post('/festival/import', [FestivalController::class, 'import'])->name('festival.import');

// Event Festival
Route::resource('/event_festival', EventFestivalController::class);
Route::post('/event_festival', [EventFestivalController::class, 'store']);
Route::get('/download_event_festival_templete', function () {
    $lastEFID = DB::table('event_festivals')->latest('evfestival_id')->first();
    $lastEFIDNumber = (int) substr($lastEFID->evfestival_id, 4);
    $nextEFIDnumber = $lastEFIDNumber + 1;
    $EFID = 'EF-' . str_pad($nextEFIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($EFID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'evfestival_id');
            $sheet->setCellValue('B1', 'competition_id');
            $sheet->setCellValue('C1', 'festival_id');
            $sheet->setCellValue('D1', 'festival_date');
            $sheet->setCellValue('E1', 'festival_time');
            $sheet->setCellValue('F1', 'evfestival_desc');
            $sheet->setCellValue('G1', 'festival_venue');
            $sheet->setCellValue('H1', 'venue_room');
            $sheet->setCellValue('I1', 'is_active');
            $sheet->setCellValue('J1', 'created_at');
            $sheet->setCellValue('K1', 'updated_at');

            $sheet->setCellValue('A2', $EFID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'eventfestival_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('eventfestival_data_download.template');

Route::post('/event_festival/import', [EventFestivalController::class, 'import'])->name('event_festival.import');


// Event Edupro Participant
Route::resource('/event_edupro_participant', EventEduproParticipantController::class);
Route::post('/event_edupro_participant', [EventEduproParticipantController::class, 'store']);
Route::get('/download_edupropar_templete', function () {
    $lastEduproPCTID = DB::table('edupro_participants')->latest('edupropar_id')->first();
    $lastEduproPCTIDNumber = (int) substr($lastEduproPCTID->edupropar_id, 4);
    $nextEduproPCTIDnumber = $lastEduproPCTIDNumber + 1;
    $EduproPCTID = 'PP-' . str_pad($nextEduproPCTIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($EduproPCTID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'edupropar_id');
            $sheet->setCellValue('B1', 'participant_id');
            $sheet->setCellValue('C1', 'jury_id');
            $sheet->setCellValue('D1', 'evedupro_id');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $EduproPCTID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'edupropar_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('edupropar_data_download.template');

Route::post('/edupropar/import', [EventEduproParticipantController::class, 'import'])->name('edupropar.import');

// Non Competition
Route::resource('/noncompe', NonCompetitionController::class);
Route::post('/noncompe', [NonCompetitionController::class, 'store']);
Route::get('/download_noncompe_templete', function () {
    $lastNPID = DB::table('non_competitions')->latest('noncompe_id')->first();
    $lastNPIDNumber = (int) substr($lastNPID->noncompe_id, 4);
    $nextNPIDnumber = $lastNPIDNumber + 1;
    $NPID = 'NP-' . str_pad($nextNPIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($NPID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'noncompe_id');
            $sheet->setCellValue('B1', 'evfestival_id');
            $sheet->setCellValue('C1', 'participant_id');
            $sheet->setCellValue('D1', 'conductor_id');
            $sheet->setCellValue('E1', 'song1_title');
            $sheet->setCellValue('F1', 'song1_composer');
            $sheet->setCellValue('G1', 'song2_title');
            $sheet->setCellValue('H1', 'song2_composer');
            $sheet->setCellValue('I1', 'order');
            $sheet->setCellValue('J1', 'is_active');
            $sheet->setCellValue('K1', 'created_at');
            $sheet->setCellValue('L1', 'updated_at');

            $sheet->setCellValue('A2', $NPID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'noncompe_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('noncompe_data_download.template');

Route::post('/noncompe/import', [NonCompetitionController::class, 'import'])->name('noncompe.import');
Route::post('/noncompe/move-order', [NonCompetitionController::class, 'moveOrder'])
    ->name('noncompe.move-order');
// Participant Category
Route::resource('/participant_category', ParticipantCategoryController::class);
Route::post('/participant_category', [ParticipantCategoryController::class, 'store']);
Route::get('/download_parcattemplete', function () {
    $lastID = DB::table('participant_categories')->latest('parcat_id')->first();
    $lastNumber = explode('-', $lastID->parcat_id);
    $nextnumber = (int)$lastNumber[1] + 1;
    $parcatID = 'PC-' . $nextnumber;

    return response()
        ->streamDownload(function () use ($parcatID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'parcat_id');
            $sheet->setCellValue('B1', 'register_id');
            $sheet->setCellValue('C1', 'participant_id');
            $sheet->setCellValue('D1', 'conductor_id');
            $sheet->setCellValue('E1', 'competition_id');
            $sheet->setCellValue('F1', 'category_id');
            $sheet->setCellValue('G1', 'roundtype_id');
            $sheet->setCellValue('H1', 'perform_order');
            $sheet->setCellValue('I1', 'is_to_grandprix');
            $sheet->setCellValue('J1', 'is_to_championship');
            $sheet->setCellValue('K1', 'is_gp_winner');
            $sheet->setCellValue('L1', 'is_active');
            $sheet->setCellValue('M1', 'is_complete');
            $sheet->setCellValue('N1', 'comptype_id');
            $sheet->setCellValue('O1', 'conductor_sub');
            $sheet->setCellValue('P1', 'schedule_id');
            $sheet->setCellValue('Q1', 'created_at');
            $sheet->setCellValue('R1', 'updated_at');

            $sheet->setCellValue('A2', $parcatID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'parcat_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('parcatdata_download.template');

Route::post('/parcat/import', [ParticipantCategoryController::class, 'import'])->name('parcat.import');

// Unpar Scholarship
Route::resource('/unpar_scholar', UnparScholarshipController::class);
Route::post('/unpar_scholar', [UnparScholarshipController::class, 'store']);
Route::get('/download_unpar_scholartemplete', function () {
    $lastUnparScholarID = DB::table('unpar_scholarships')->latest('scholarship_id')->first();
    $lasttUnparScholarIDNumber = (int) substr($lastUnparScholarID->scholarship_id, 4);
    $nexttUnparScholarIDnumber = $lasttUnparScholarIDNumber + 1;
    $unparScholarID = 'SH-' . str_pad($nexttUnparScholarIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($unparScholarID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'scholarship_id');
            $sheet->setCellValue('B1', 'parcat_id');
            $sheet->setCellValue('C1', 'scholarship_value');
            $sheet->setCellValue('D1', 'created_at');
            $sheet->setCellValue('E1', 'updated_at');

            $sheet->setCellValue('A2', $unparScholarID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'unpar_scholar_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('unpar_scholardata_download.template');

Route::post('/unpar_scholar/import', [UnparScholarshipController::class, 'import'])->name('unpar_scholar.import');

// Venues
Route::resource('/venue', VenueController::class);
Route::post('/venue', [VenueController::class, 'store']);
Route::get('/download_venue_templete', function () {
    $lastVenueID = DB::table('venues')->latest('venue_id')->first();
    $lastVenueIDNumber = (int) substr($lastVenueID->venue_id, 4);
    $nextVenueIDnumber = $lastVenueIDNumber + 1;
    $VenueID = 'VN-' . str_pad($nextVenueIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($VenueID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'venue_id');
            $sheet->setCellValue('B1', 'venue_name');
            $sheet->setCellValue('C1', 'city_id');
            $sheet->setCellValue('D1', 'venue_photos');
            $sheet->setCellValue('E1', 'venue_maps');
            $sheet->setCellValue('F1', 'venue_fulladdress');
            $sheet->setCellValue('G1', 'venue_acronym');
            $sheet->setCellValue('H1', 'created_at');
            $sheet->setCellValue('I1', 'updated_at');

            $sheet->setCellValue('A2', $VenueID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'venue_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('venue_data_download.template');

Route::post('/venue/import', [VenueController::class, 'import'])->name('venue.import');


// Competition Venue
Route::resource('/competition_venue', CompetitionVenueController::class);
Route::post('/competition_venue', [CompetitionVenueController::class, 'store']);
Route::get('/download_compvenue_templete', function () {
    $lastCVID = DB::table('competition_venues')->latest('compvenue_id')->first();
    $lastCVIDNumber = (int) substr($lastCVID->compvenue_id, 4);
    $nextCVIDnumber = $lastCVIDNumber + 1;
    $CVID = 'CV-' . str_pad($nextCVIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($CVID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'compvenue_id');
            $sheet->setCellValue('B1', 'competition_id');
            $sheet->setCellValue('C1', 'venue_id');
            $sheet->setCellValue('D1', 'venue_status');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $CVID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'compvenue_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('compvenue_data_download.template');

Route::post('/compvenue/import', [CompetitionVenueController::class, 'import'])->name('compvenue.import');

// User
Route::resource('/user', UserController::class);
Route::post('/user', [UserController::class, 'store']);
Route::get('/download_user_templete', function () {
    $lastUserID = DB::table('users')->latest('user_id')->first();
    $lastUserIDNumber = (int) substr($lastUserID->user_id, 4);
    $nextUserIDnumber = $lastUserIDNumber + 1;
    $userID = 'US-' . str_pad($nextUserIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($userID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'user_id');
            $sheet->setCellValue('B1', 'user_name');
            $sheet->setCellValue('C1', 'user_email');
            $sheet->setCellValue('D1', 'user_role_id');
            $sheet->setCellValue('E1', 'user_password');
            $sheet->setCellValue('F1', 'user_is_suspended');
            $sheet->setCellValue('G1', 'user_is_active');
            $sheet->setCellValue('H1', 'created_at');
            $sheet->setCellValue('I1', 'updated_at');

            $sheet->setCellValue('A2', $userID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'user_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('user_data_download.template');

Route::post('/user/import', [UserController::class, 'import'])->name('user.import');

// Role
Route::resource('/role', RoleController::class);
Route::post('/role', [RoleController::class, 'store']);

Route::get('/download_role_templete', function () {
    $lastRoleID = DB::table('roles')->latest('role_id')->first();
    $lastRoleIDNumber = (int) substr($lastRoleID->role_id, 4);
    $nextRoleIDnumber = $lastRoleIDNumber + 1;
    $roleID = 'RS-' . str_pad($nextRoleIDnumber, 4, '0', STR_PAD_LEFT);

    return response()
        ->streamDownload(function () use ($roleID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'role_id');
            $sheet->setCellValue('B1', 'role_name');
            $sheet->setCellValue('C1', 'role_display');
            $sheet->setCellValue('D1', 'role_desc');
            $sheet->setCellValue('E1', 'created_at');
            $sheet->setCellValue('F1', 'updated_at');

            $sheet->setCellValue('A2', $roleID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'role_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('role_data_download.template');

Route::post('/role/import', [RoleController::class, 'import'])->name('role.import');

// Ceremony Slide
Route::resource('/ceremony_slide', CeremonySlideController::class);
Route::post('/ceremony_slide', [CeremonySlideController::class, 'store']);
Route::get('/download_ceremonyslidetemplete', function () {
    $lastCSID = DB::table('ceremony_slides')->latest('ceremony_slide_id')->first();

    if ($lastCSID === null) {
        $CSID = 'CS-0001';
    } else {
        $lastCSIDNumber = (int) substr($lastCSID->ceremony_slide_id, 4);
        $nextCSIDnumber = $lastCSIDNumber + 1;
        $CSID = 'CS-' . str_pad($nextCSIDnumber, 4, '0', STR_PAD_LEFT);
    }

    return response()
        ->streamDownload(function () use ($CSID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'ceremony_slide_id');
            $sheet->setCellValue('B1', 'event_schedule_id');
            $sheet->setCellValue('C1', 'slide_type');
            $sheet->setCellValue('D1', 'header');
            $sheet->setCellValue('E1', 'performer_name');
            $sheet->setCellValue('F1', 'speaker_name');
            $sheet->setCellValue('G1', 'speaker_position');
            $sheet->setCellValue('H1', 'province_name');
            $sheet->setCellValue('I1', 'choir_name');
            $sheet->setCellValue('J1', 'from');
            $sheet->setCellValue('K1', 'conductor');
            $sheet->setCellValue('L1', 'slide_order');
            $sheet->setCellValue('M1', 'image_url');
            $sheet->setCellValue('N1', 'created_at');
            $sheet->setCellValue('O1', 'updated_at');
            $sheet->setCellValue('A2', $CSID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'ceremonyslide_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('ceremonyslide_data_download.template');
Route::post('/ceremony_slide/move-order', [CeremonySlideController::class, 'moveOrder'])
    ->name('ceremony-slide.move-order');
Route::post('/ceremony_slide/import', [CeremonySlideController::class, 'import'])->name('ceremony_slide.import');

// Ceremony Slide Song
Route::resource('/ceremonyslide_song', CeremonySlideSongController::class);
Route::post('/ceremonyslide_song', [CeremonySlideSongController::class, 'store']);
Route::get('/download_ceremonyslidesongtemplete', function () {
    $lastCSPPID = DB::table('ceremony_songprograms')->latest('ceremony_sp_id')->first();

    if ($lastCSPPID === null) {
        $CSPID = 'SP-0001';
    } else {
        $lastCSPIDNumber = (int) substr($lastCSPPID->ceremony_sp_id, 4);
        $nextCSPIDnumber = $lastCSPIDNumber + 1;
        $CSPID = 'SP-' . str_pad($nextCSPIDnumber, 4, '0', STR_PAD_LEFT);
    }


    return response()
        ->streamDownload(function () use ($CSPID) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->setCellValue('A1', 'ceremony_sp_id');
            $sheet->setCellValue('B1', 'ceremony_slide_id');
            $sheet->setCellValue('C1', 'song_title');
            $sheet->setCellValue('D1', 'song_composer');
            $sheet->setCellValue('E1', 'song_order');
            $sheet->setCellValue('F1', 'created_at');
            $sheet->setCellValue('G1', 'updated_at');
            $sheet->setCellValue('A2', $CSPID);

            $write = new Xlsx($spreadsheet);
            $write->save('php://output');
        }, 'ceremonyslide_song_templete.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
})->name('ceremonyslide_song_data_download.template');

Route::post('/ceremonyslide_song/import', [CeremonySlideSongController::class, 'import'])->name('ceremonyslide_song.import');
Route::post('/ceremony_sp/move-order', [CeremonySlideSongController::class, 'moveOrder'])
    ->name('ceremony_sp.move-order');

Route::post('/datatable/country', [CountryController::class, 'datatable']);
Route::post('/datatable/user', [UserController::class, 'datatable']);
Route::post('/datatable/role', [RoleController::class, 'datatable']);
Route::post('/datatable/province', [ProvinceController::class, 'datatable']);
Route::post('/datatable/city', [CityController::class, 'datatable']);
Route::post('/datatable/competition', [CompetitionController::class, 'datatable']);
Route::post('/datatable/competition_type', [CompetitionTypeController::class, 'datatable']);
Route::post('/datatable/round_type', [RoundTypeController::class, 'datatable']);
Route::post('/datatable/category', [CategoryController::class, 'datatable']);
Route::post('/datatable/participant', [ParticipantController::class, 'datatable']);
Route::post('/datatable/conductor', [ConductorController::class, 'datatable']);
Route::post('/datatable/song', [SongController::class, 'datatable']);
Route::post('/datatable/medal', [MedalController::class, 'datatable']);
Route::post('/datatable/jury', [JuryController::class, 'datatable']);
Route::post('/datatable/jury_competition', [JuryCompetitionController::class, 'datatable']);
Route::post('/datatable/education_program', [EducationProgramController::class, 'datatable']);
Route::post('/datatable/event_edupro', [EventEduproController::class, 'datatable']);
Route::post('/datatable/score', [ScoreController::class, 'datatable']);
Route::post('/datatable/schedule', [EventScheduleController::class, 'datatable']);
Route::post('/datatable/award', [AwardController::class, 'datatable']);
Route::post('/datatable/special_award', [SpecialAwardController::class, 'datatable']);
Route::post('/datatable/category_competition', [CategoryCompetitionController::class, 'datatable']);
Route::post('/datatable/festival', [FestivalController::class, 'datatable']);
Route::post('/datatable/event_festival', [EventFestivalController::class, 'datatable']);
Route::post('/datatable/event_edupro_participant', [EventEduproParticipantController::class, 'datatable']);
Route::post('/datatable/participant_category', [ParticipantCategoryController::class, 'datatable']);
Route::post('/datatable/unpar_scholar', [UnparScholarshipController::class, 'datatable']);
Route::post('/datatable/venue', [VenueController::class, 'datatable']);
Route::post('/datatable/competition_venue', [CompetitionVenueController::class, 'datatable']);
Route::post('/datatable/performance_order', [PerformanceOrderController::class, 'datatable']);
Route::post('/datatable/awarding', [AwardingController::class, 'datatable']);
Route::post('/datatable/participant/{participant_id}/history', [ParticipantController::class, 'datatableHistory']);
Route::post('/datatable/participant/{participant_id}/specialaward', [ParticipantController::class, 'datatableSA']);
Route::post('/datatable/parcat_list', [ParCatListController::class, 'datatable']);
Route::post('/datatable/ceremony_slide', [CeremonySlideController::class, 'datatable']);
Route::post('/datatable/ceremonyslide_song', [CeremonySlideSongController::class, 'datatable']);
Route::post('/datatable/ceremony', [CeremonyController::class, 'datatable']);
Route::post('/datatable/generate_noncompe', [GenerateNCController::class, 'datatable']);
Route::post('/datatable/noncompe', [NonCompetitionController::class, 'datatable']);

Route::get('/getCategory/{comptype}', [ParticipantCategoryController::class, 'getCategory']);
Route::get('/getParticipant/{competition_id}', [UnparScholarshipController::class, 'getParticipant']);
Route::get('/getParticipantSA/{competition_id}', [SpecialAwardController::class, 'getParticipantSA']);
Route::get('/getParticipant/{competition_id}', [ScoreController::class, 'getParticipant']);
Route::get('/getParticipantSong/{competition_id}/{comptype_id}/{roundtype_id}', [SongController::class, 'getParticipantSong']);
Route::get('/getProvince/{country_id}', [CityController::class, 'getProvince']);
Route::get('/getVenue/{competition_id}', [EventScheduleController::class, 'getVenue']);
Route::get('/getVenue/{competition_id}', [EventFestivalController::class, 'getVenue']);
Route::get('/getVenue/{competition_id}', [EventEduproController::class, 'getVenue']);
Route::get('/getEventSchedule/{competition_id}', [ParticipantCategoryController::class, 'getEventSchedule']);
Route::get('/getCeremony/{competition_id}', [CeremonyController::class, 'getCeremony']);
Route::get('/getConductor2List/{conductor1_id}', [ParticipantCategoryController::class, 'getConductor2List']);
Route::get('/getParticipantEduPro/{competition_id}', [EventEduproParticipantController::class, 'getParticipantEduPro']);
Route::get('/getJuryEduPro/{competition_id}', [EventEduproParticipantController::class, 'getJuryEduPro']);
Route::get('/getEduPro/{competition_id}', [EventEduproParticipantController::class, 'getEduPro']);
Route::get('/getMedal/{scoreformat}', [ScoreController::class, 'getMedal']);
Route::get('/getSession/{competition_id}', [PerformanceOrderController::class, 'getSessionList']);
Route::get('/getSessionListForAwarding/{competition_id}', [AwardController::class, 'getSessionListForAwarding']);
Route::get('/getCompetitionDateInterval/{competition_id}', [PerformanceOrderController::class, 'getDateInterval']);
Route::get('/getEventScheduleForSlide/{competition_id}', [CeremonySlideController::class, 'getEventScheduleSlide']);
Route::get('/getEventScheduleForSong/{competition_id}', [CeremonySlideSongController::class, 'getEventScheduleSong']);
Route::get('/getSlideForChoir/{event_schedule_id}', [CeremonySlideSongController::class, 'getSlideForChoir']);
Route::get('/getFestival/{competition_id}', [NonCompetitionController::class, 'getFestival']);
Route::get('/getEVFestival/{competition_id}', [GenerateNCController::class, 'getEVFestival']);
