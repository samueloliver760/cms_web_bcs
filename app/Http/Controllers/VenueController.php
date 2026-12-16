<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\VenueImport;
use App\Models\Venues;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class VenueController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('venue.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name')
            ->where('cities.country_id', '=', 'CO-0001')
            ->orderBy('cities.city_name', 'asc')
            ->get();

        return view('view_venue.venue.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('venue.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name')
            ->where('cities.country_id', '=', 'CO-0001')
            ->orderBy('cities.city_name', 'asc')
            ->get();

        return view('view_venue.venue.create', $data);
    }

    public function store(Request $request)
    {
        $messages = [
            'venue_name.required' => 'Venue name must be filled !',
            'venue_name.unique' => 'Inputted data has been existed. Please input another data !',
            'city_list.required' => 'City must be filled !',
            'venue_address.required' => 'Venue address must be filled !',
            'venue_map.required' => 'Venue map must be filled !',
            'venue_photo.size' => 'Venue photo must 6 photos !',
            'venue_photo.*.image' => 'Each venue photo must be an image !',
            'venue_photo.*.mimes' => 'Venue photo must be a jpeg, png, or jpg file !',
        ];

        $rules = [
            'venue_name' => ['required', Rule::unique('venues', 'venue_name')],
            'city_list' => ['required', 'not_in:0'],
            'venue_address' => ['required'],
            'venue_map' => ['required'],
            'venue_photo' => ['nullable', 'size:6'],
            'venue_photo.*' => ['image', 'mimes:jpeg,png,jpg'],
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first()
            ]);
        }

        $uploadedPaths = [];
        $venue_photos = [];

        try {
            foreach ($request->file('venue_photo', []) as $photo) {
                $path = 'venue/' . $photo->hashName();
                $stream = fopen($photo->getRealPath(), 'rb');

                Storage::disk('s3')->put($path, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }
                unset($stream);

                $uploadedPaths[] = $path;
                $venue_photos[] = Storage::disk('s3')->url($path);
            }

            DB::beginTransaction();

            $lastVenue = DB::table('venues')
                ->orderByDesc('venue_id')
                ->lockForUpdate()
                ->value('venue_id');

            $nextNumber = $lastVenue ? ((int) substr($lastVenue, 3)) + 1 : 1;
            $venueId = 'VN-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            Log::info($venue_photos);

            Venues::create([
                'venue_id' => $venueId,
                'venue_name' => $request->input('venue_name'),
                'city_id' => $request->input('city_list'),
                'venue_photos' => $venue_photos,
                'venue_maps' => $request->input('venue_map') ?: null,
                'venue_fulladdress' => $request->input('venue_address') ?: null,
                'venue_acronym' => $request->input('venue_acryonym') ?: null,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => null,
            ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'intended_url' => route('venue.index')
            ]);
        } catch (Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (!empty($uploadedPaths)) {
                Storage::disk('s3')->delete($uploadedPaths);
            }

            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('venue.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['venue'] = Venues::findOrFail($id);

        $venue_city = $data['venue']->city_id;

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name')
            ->where('cities.city_id', $venue_city)
            ->first();

        return view('view_venue.venue.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $messages = [
            'existing_photos.array' => 'Invalid existing photos format !',
            'venue_photo.array' => 'Invalid venue photo format !',
            'venue_photo.max' => 'Venue photo must 6 photos !',
            'venue_photo.*.image' => 'Each venue photo must be an image !',
            'venue_photo.*.mimes' => 'Venue photo must be a jpeg, png or jpg file !',
            'venue_photo.*.max' => 'Each venue photo must not exceed 2 MB !',
        ];

        $rules = [
            'existing_photos' => ['nullable', 'array'],
            'existing_photos.*' => ['string'],
            'venue_photo' => ['nullable', 'array', 'max:6'],
            'venue_photo.*' => ['image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first(),
            ]);
        }

        $venue = Venues::findOrFail($id);

        $oldPhotos = is_array($venue->venue_photos)
            ? $venue->venue_photos
            : (json_decode($venue->venue_photos, true) ?? []);

        $keptPhotos = array_values(array_intersect(
            $oldPhotos,
            $request->input('existing_photos', [])
        ));

        $newFiles = $request->file('venue_photo', []);

        if ((count($keptPhotos) + count($newFiles)) !== 6) {
            return response()->json([
                'status' => 0,
                'message' => 'Venue photo must 6 photos !',
            ]);
        }

        $newlyUploadedPaths = [];
        $newlyUploadedUrls = [];

        try {
            foreach ($newFiles as $file) {
                $path = 'venue/' . $file->hashName();
                $stream = fopen($file->getRealPath(), 'rb');

                Storage::disk('s3')->put($path, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }
                unset($stream);

                $newlyUploadedPaths[] = $path;
                $newlyUploadedUrls[] = Storage::disk('s3')->url($path);
            }

            $finalPhotos = array_values(array_merge($keptPhotos, $newlyUploadedUrls));

            DB::beginTransaction();

            $venue->update([
                'venue_maps' => $request->input('venue_map') ?: null,
                'venue_fulladdress' => $request->input('venue_address') ?: null,
                'venue_acronym' => $request->input('venue_acronym') ?: null,
                'venue_photos' => $finalPhotos,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();

            $removedUrls = array_diff($oldPhotos, $keptPhotos);
            if (!empty($removedUrls)) {
                $bucket = config('filesystems.disks.s3.bucket');
                $pathsToDelete = array_map(function ($url) use ($bucket) {
                    $key = ltrim((string) parse_url($url, PHP_URL_PATH), '/');
                    if ($bucket && str_starts_with($key, $bucket . '/')) {
                        $key = substr($key, strlen($bucket) + 1);
                    }
                    return $key;
                }, $removedUrls);

                Storage::disk('s3')->delete(array_filter($pathsToDelete));
            }

            return response()->json([
                'status' => 1,
                'intended_url' => route('venue.index'),
            ]);
        } catch (Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (!empty($newlyUploadedPaths)) {
                Storage::disk('s3')->delete($newlyUploadedPaths);
            }

            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('venue.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $venues = DB::table('venues')
            ->select(
                'venues.venue_id',
                'venues.venue_name',
                'cities.city_name',
                'venues.venue_fulladdress',
                'venues.venue_acronym',
                'venues.created_at',
                'venues.updated_at'
            )
            ->join('cities', 'venues.city_id', 'cities.city_id');

        if ($request->filter_venue) {
            $venues
                ->where('venues.venue_name', 'like', "%{$request->filter_venue}%");
        }

        if ($request->filter_city) {
            $venues
                ->where('cities.city_id', $request->filter_city);
        }

        return DataTables::of($venues)
            ->addColumn(
                'action',
                function ($vn) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('venue/' . $vn->venue_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $vn->venue_id . '" onclick="deleteVenue($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . 'Delete' . '
                                </a>
                            </li>
                            ';
                    $buttons .= '<ul>
                            </div>
                        </div>';

                    return $buttons;
                }
            )
            ->editColumn('created_at', function ($vn) {
                return $vn->created_at ? with(new Carbon($vn->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($vn) {
                return $vn->updated_at ? with(new Carbon($vn->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('venue.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Venues::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('venue.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('venue.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_venue_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new VenueImport, $request->file('import_venue_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('venue.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('venue.index');
        }
    }
}
