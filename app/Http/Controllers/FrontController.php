<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class FrontController extends Controller
{
    public function index()
    {
        return view('fornt.multi_home');
    }
    
    function new_homepage()
    {
        return view('fornt.new_homepage');
    }
    
    function testPage()
    {
        return view('fornt.testPage');
    }
    
    function mediaKit()
    {
        return view('fornt.mediaKit');
    }
    
    function exhibition_access_test()
    {
        return view('fornt.exhibition_access_test');
    }
    
    function delegate_access()
    {
        $paymentStatus = 'pending';
        if(isset($_GET['id']))
        {
            $getDetails = DB::table('sponsorships')->where('id',$_GET['id'])->get();
            if($getDetails->count() > 0)
            {
                if($getDetails[0]->payment_status != 'pending')
                {
                    $paymentStatus = 'paid';
                }
            }
        }
        return view('fornt.delegate_access',compact('paymentStatus'));
    }
    
    function sponsor_access()
    {
        return view('fornt.sponsor_access');
    }
    
    function exhibition_access()
    {
        $paymentStatus = 'pending';
        if(isset($_GET['id']))
        {
            $getDetails = DB::table('sponsorships')->where('id',$_GET['id'])->get();
            if($getDetails->count() > 0)
            {
                if($getDetails[0]->payment_status != 'pending')
                {
                    $paymentStatus = 'paid';
                }
            }
        }
        return view('fornt.exhibition_access',compact('paymentStatus'));
    }
    
    function indexNew()
    {
        return view('fornt.indexNew');
    }
    public function multi()
    {
        return view('fornt.multi_step');
    }
    
    function multi_new()
    {
        return view('fornt.multi_new');
    }
    
    function index_new()
    {
        return view('fornt.multi_home');
    }
    function sendSampleTemplate()
    {
        $email   = "hirenshah026@gmail.com";
        $subject = 'Sample Template';
        $view    = 'mail.sampleTemplate';
    
        $result = (new PHPMailerController)->sendsamplemail(
            $view,
            $email,
            $subject,
            ['shivaguptabca@gmail.com', 'shammtechits@gmail.com','designwalajhansi@gmail.com','arpitamatharu@gmail.com']
        );
    
        echo $result;
        die();
    }
    
    function sampleTemplate()
    {
        return view('mail.sampleTemplate');
    }
    
    function indexShiva()
    {
        return view('fornt.indexShiva');
    }

    public function refund_policy()
    {
        return view('fornt.refund_policy');
    }
    public function privacy_policy()
    {
        return view('fornt.privacy_policy');
    }
    public function cookies_policy()
    {
        return view('fornt.cookies_policy');
    }
    public function term_and_condition()
    {
        return view('fornt.term_and_condition');
    }
    public function thankyou(Request $request)
    {
        // You can also fetch flash message or API key from session
        $successMessage = session('success', 'Thank you for your purchase!');

        return view('fornt.thankyou', compact('successMessage'));
    }

    public function purchasePackage(Request $request)
    {
        $guestName  = $request->name;
        $guestEmail = $request->email;
        $guestPhone = $request->phone;

        $package = DB::table('packages')->where('id', $request->package_id)->first();

        if (!$package) {
            return response()->json(['status' => 'error', 'message' => 'Invalid package'], 400);
        }

        $startDate = Carbon::now();
        $endDate   = Carbon::now()->addDays($package->duration);

        // insert package record without user_id
        DB::table('user_packages')->insert([
            'name'       => $guestName,
            'email'      => $guestEmail,
            'phone'      => $guestPhone,
            'package_id' => $package->id,
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Package activated successfully!',
            'redirect_url' => route('thankyou')
        ]);
    }

    function buyPackage($id)
    {
        $package = DB::table('packages')->where('id', $id)->first();

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        // Show checkout page (with Razorpay/Stripe/PayPal)
        return view('fornt.buyPackage', compact('package'));
    }

    public function package()
    {
        return view('fornt.package');
    }

    public function service_details($slug)
    {
        $ser_del=DB::table('our_services')->where('status',1)->where('slug',$slug??'na')->get();
        if(count($ser_del)==0)
        {
            return  redirect('/');
        }
        $ser_del=$ser_del[0];
        return view('fornt.service_details',compact('slug','ser_del'));
    }
    public function contact_us(Request $request)
    {
        if(count($_POST) > 0)
        {
            $validatedData = $request->validate([
                'name'=>'required',
                'mobile'=>'required|numeric|digits_between:10,11',
                'email'=>'required|email',
                'message'=>'required'

            ]);
            $data['name']=$request->name;
            $data['mobile']=$request->mobile;
            $data['email']=$request->mobile;
            $data['message']=$request->message;

            $ids= DB::table('contact_us')->insertGetId($data);
            if($ids)
            {
                $st='success';$mess='You have successfully Send message contact soon.';
            }
            else
            {
                $st='error';$mess='Error while add this details try again.';
            }
            return back() ->with($st,$mess);
        }

        return view('fornt.contact_us');
    }
    public function comming_soon($slug='na')
    {
        $ser_del=DB::table('our_services')->where('status',1)->where('slug',$slug??'na')->get();
        if(count($ser_del) > 0)
        {
            return  $this->service_details($slug);
        }
        return view('fornt.comming_soon');
    }
    public function foldertoDB()
    {
        $folderPath = public_path('uploads/client_data');  // Access the public/uploads folder

        // Check if the folder exists
        if (File::exists($folderPath))
        {
            // Get all files in the folder
            $files = File::files($folderPath);

              // dd($files);
                foreach ($files as $file) {
                    // Extract file data, like name, size, and path
                    $fileName = $file->getFilename();
                    $fileSize = $file->getSize();
                    $filePath = 'uploads/client_data/' . $file->getFilename();  // Path relative to public directory

                    // Insert data into the database
                    DB::table('our_clients')->insert([
                        'name' => ucwords(str_replace('.PNG','',$fileName)),
                        'alt' =>'Shammtech IT Client',
                        'logo_img' => $filePath,  // Store the relative path in the database

                    ]);
            }
        }
    }
}
