<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use App\Services\ActivityService;

class AdminController extends Controller
{
    public function dashboard()
    {
        $title='dashboard';

        return view('admin.dashboard.home',compact('title'));
    }
    
    function create_template()
    {
        $title='Create Template';

        return view('admin.dashboard.create_template',compact('title'));
    }
    
    public function floor_check(Request $request)
    {
        $stalls = DB::table('exhibition_stalls as es')
            ->leftJoin('stall_bookings as sb',
                DB::raw('es.stall_code COLLATE utf8mb4_unicode_ci'), '=',
                DB::raw('sb.stall_code COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('sponsorships as sp', 'sb.sponsorship_id', '=', 'sp.id')
            ->select(
                'es.*',
                'sb.id              as booking_id',
                'sb.sponsorship_id  as sponsor_id',
                'sb.qty             as booking_qty',
                'sb.amount          as booking_amount',
                'sb.created_at      as booked_at',
                'sp.company_name',
                'sp.contact_person',
                'sp.phone',
                'sp.email',
                'sp.city',
                'sp.state',
                'sp.gst_id',
                'sp.payment_status',
                'sp.coupon_used'
            )
            ->orderBy('es.stall_code', 'asc')
            ->get();
    
        $phases    = DB::table('exhibition_stalls')->distinct()->whereNotNull('phase')->where('phase','!=','')->orderBy('phase')->pluck('phase');
        $locations = DB::table('exhibition_stalls')->distinct()->whereNotNull('location_desc')->where('location_desc','!=','')->orderBy('location_desc')->pluck('location_desc');
    
        $bookingStats = DB::table('stall_bookings')->selectRaw('
            COUNT(*)                       as total_bookings,
            COALESCE(SUM(qty), 0)          as total_qty,
            COALESCE(SUM(amount), 0)       as total_amount,
            COUNT(DISTINCT sponsorship_id) as unique_sponsors
        ')->first();
    
        // ★ Counts now driven by is_booked / is_reserved flags — not booking_id ★
        $totalStalls    = $stalls->count();
        $bookedCount    = $stalls->filter(fn($s) => (bool) $s->is_booked)->count();
        $reservedCount  = $stalls->filter(fn($s) => !$s->is_booked && (bool) $s->is_reserved)->count();
        $availableCount = $stalls->filter(fn($s) => !$s->is_booked && !$s->is_reserved)->count();
    
        return view('admin.dashboard.floor_check', compact(
            'stalls', 'phases', 'locations',
            'bookingStats', 'totalStalls', 'bookedCount', 'reservedCount', 'availableCount'
        ));
    }
    
    public function floor_check_update_status(Request $request)
    {
        $status = $request->input('status');
        $id     = (int) $request->input('id');
    
        if (!$id || !in_array($status, ['available', 'reserved'])) {
            return response()->json(['success' => false, 'message' => 'Invalid input.'], 422);
        }
    
        $stall = DB::table('exhibition_stalls')->where('id', $id)->first();
    
        if (!$stall) {
            return response()->json(['success' => false, 'message' => 'Stall not found.'], 404);
        }
    
        // Booked stalls can only be marked as available
        if ($stall->is_booked && $status !== 'available') {
            return response()->json(['success' => false, 'message' => 'Booked stall can only be marked as Available.'], 422);
        }
    
        DB::transaction(function () use ($stall, $status) {
    
            // If stall was booked and we're freeing it — remove from stall_bookings
            if ($stall->is_booked && $status === 'available') {
                DB::table('stall_bookings')
                    ->where('stall_code', $stall->stall_code)
                    ->delete();
            }
    
            // Update exhibition_stalls flags
            $update = $status === 'reserved'
                ? ['is_reserved' => 1, 'is_booked' => 0]
                : ['is_reserved' => 0, 'is_booked' => 0];
    
            DB::table('exhibition_stalls')
                ->where('id', $stall->id)
                ->update($update);
        });
    
        return response()->json([
            'success' => true,
            'message' => 'Stall marked as ' . $status . ' successfully.',
        ]);
    }
    
    public function floor_check_bulk_status(Request $request)
    {
        $status = $request->input('status');
        $ids    = $request->input('ids', []);
    
        if (empty($ids) || !is_array($ids) || !in_array($status, ['available', 'reserved'])) {
            return response()->json(['success' => false, 'message' => 'Invalid input.'], 422);
        }
    
        $ids = array_filter(array_map('intval', $ids));
    
        $update = $status === 'reserved'
            ? ['is_reserved' => 1, 'is_booked' => 0]
            : ['is_reserved' => 0, 'is_booked' => 0];
    
        // ★ where('is_booked', 0) — never overwrite booked stalls in bulk ★
        $updated = DB::table('exhibition_stalls')
            ->whereIn('id', $ids)
            ->where('is_booked', 0)
            ->update($update);
    
        return response()->json([
            'success' => true,
            'message' => $updated . ' stall(s) marked as ' . $status . ' successfully.',
        ]);
    }
    
    public function floor_check_delete(Request $request)
    {
        $id = (int) $request->input('id');
    
        if (!$id) {
            return response()->json(['success' => false, 'message' => 'Invalid stall ID.'], 422);
        }
    
        $stall = DB::table('exhibition_stalls')->where('id', $id)->first();
        if (!$stall) {
            return response()->json(['success' => false, 'message' => 'Stall not found.'], 404);
        }
    
        DB::table('exhibition_stalls')->where('id', $id)->delete();
    
        return response()->json([
            'success' => true,
            'message' => 'Stall deleted successfully.',
        ]);
    }

    function new_bulk_email()
    {
        $title='New Bulk Email';

        return view('admin.dashboard.new_bulk_email',compact('title'));
    }

    function send_sample_email(Request $request)
    {
        if (!$request->has('emails') || empty($request->emails)) {
            return response()->json([
                'success' => false,
                'message' => 'Please select at least one recipient.'
            ], 400);
        }

        $emails        = $request->emails;
        $subject       = $request->subject;
        $messageBody   = $request->message;

        $successList = [];
        $failedList  = [];

        foreach ($emails as $recipientEmail) {
            $getName = DB::table('users')->where('email',$recipientEmail)->get();
            $result = (new PHPMailerController)->sendsamplemail(
                'mail.sampleTemplate',
                $recipientEmail,
                $getName[0]->name,
                $subject
            );

            if ($result === true) {
                $successList[] = $recipientEmail;
            } else {
                $failedList[] = $recipientEmail;
            }
        }

        $sentCount   = count($successList);
        $failedCount = count($failedList);
        $totalCount  = count($emails);

        if ($sentCount === 0) {
            return response()->json([
                'success'       => false,
                'message'       => 'All emails failed to send. Check SMTP settings.',
                'sent_count'    => 0,
                'failed_emails' => $failedList,
            ], 500);
        }

        return response()->json([
            'success'       => true,
            'message'       => "Bulk email completed! {$sentCount} of {$totalCount} emails sent successfully.",
            'sent_count'    => $sentCount,
            'failed_emails' => $failedList,
        ]);
    }

    public function logs_activity()
    {
       $activities = DB::table('user_activities')
        ->orderByDesc('id')
        ->get()
        ->map(function($log){
            $decoded = json_decode($log->record_data, true);
            $log->record_data = $decoded === null ? $log->record_data : $decoded;
            return $log;
        });
        return view('admin.dashboard.log_activity', compact('activities'));
    }

    public function task_management()
    {
        return view('admin.dashboard.task_management');
    }

    public function login(Request $request)
    {
        if(count($_POST) > 0)
        {
            $admin_info = DB::table('admin')->where('email',$request->email??'nono')->where('password',$request->password??'nono')->get();
            if(count($admin_info) > 0)
            {
                $admin_info=$admin_info[0];
                Session::put('key',$admin_info);
                ActivityService::log($admin_info->id,'login', 'users', $admin_info);
                return  redirect('/admin/dashboard');
            }
            else
            {
                return redirect()->back()->with('error','This Account not authorized');
            }
        }
        return view('admin.auth.login');
    }

    public function contact_us(Request $request)
    {
        $title='contact_us';
        $con_list = DB::table('contact_us')->get();
        if(isset($_GET['delid']))
        {
            DB::table('contact_us')->where('id',$request->delid??0)->delete();
            return redirect()->back()->with('success','Contact Details Deleted successfully');
        }
        return view('admin.dashboard.contact_us',compact('title','con_list'));
    }

    public function ckeditor_image_upload(Request $request)
    {
        $upload_dir = public_path('/uploads/ckeditor_ser/');

        if ($_FILES['upload'])
        {
            $file = $_FILES['upload'];
            $target_file = $upload_dir . basename($file['name']);
            $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);

            if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif']))
            {
                $fileName = time().str_replace(' ', '',$_FILES['upload']['name']);
                $img=$request->upload->move(public_path('uploads/ckeditor_ser/'), $fileName);
                if ($img) {
                    echo json_encode([
                        'uploaded' => true,
                        'fileName' => basename($file['name']),
                        'url' => url('uploads/ckeditor_ser/') . '/'.$fileName
                    ]);
                } else {
                    echo json_encode(['uploaded' => false, 'error' => 'Failed to upload image.']);
                }
            } else {
                echo json_encode(['uploaded' => false, 'error' => 'Invalid image type.']);
            }
        }
        else
        {
            echo json_encode(['uploaded' => false, 'error' => 'Missing Some Data.']);
        }
    }

    public function logout()
    {
        ActivityService::log( Session::get('key')->id??0,'logout', 'users', Session::get('key')??null );
        Session::flush();
        return  redirect('/admin/dashboard');
    }
}