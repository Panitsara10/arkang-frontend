<?php

use App\Http\Controllers\ArkangCollController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MycartController;
use App\Http\Controllers\MyOrderController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarcodeController;
use Faker\Core\Barcode;
use App\Http\Controllers\PolicyController;
//use Mail;

//
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [ArkangCollController::class, 'index']);
Route::get('/get_prod_by_type/{id}/{id_cat}', [ArkangCollController::class, 'get_prod_by_type']);
Route::get('/get_prod_content/{id}', [ArkangCollController::class, 'get_prod_content']);
Route::get('get_prod_outlet/{id}', [ArkangCollController::class, 'get_prod_outlet']);
Route::get('get_prod_70/{id}', [ArkangCollController::class, 'get_prod_70']);
Route::get('/show_menu_account', [ArkangCollController::class, 'show_menu_account']);
Route::get('/show_menu_about', [ArkangCollController::class, 'show_menu_about']);
Route::get('/show_menu_contact', [ArkangCollController::class, 'show_menu_contact']);
Route::get('show_prod_page/{id}', [ArkangCollController::class, 'show_prod_page']);
Route::get('/get_modal_prod_preview/{id}', [ArkangCollController::class, 'get_modal_prod_preview']);
Route::get('get_prod_lab_grown/{id}/{id_cat}', [ArkangCollController::class, 'get_prod_lab_grown']);
// Route::get('/register', [RegistrationController::class, 'create']);
// Route::post('/register', [RegistrationController::class, 'create_user']);
// Route::post('/update_user', [RegistrationController::class, 'update_user']);

// view order
Route::get('/print-order', function () {
    return view('order.print');
});
// // หน้า Login
Route::get('/login', [AuthController::class, 'ShowLogin']);
Route::post('login', [AuthController::class, 'CheckLogin']);
Route::get('logout', [AuthController::class, 'LogOut']);

//Route::get('/create_thumimg', [TestImgController::class, 'create_thumimg']);

//Route::get('/show_img', [TestImgController::class, 'show_img']);

// Route::get('/confirmmail/{id}', [RegistrationController::class, 'confirmmail']);

Route::post('/mycart', [MycartController::class, 'ShowMyCart']);
Route::get('/add_prod_to_cart', function () {return redirect('/');});
Route::post('/add_prod_to_cart', [MycartController::class, 'AddProdToCart']);
Route::post('/remove_prod_on_cart/{id}', [MycartController::class, 'RemoveProdOnCart']);

Route::post('/update_cart_trans', [MycartController::class, 'UpdateCartTrans']);
Route::post('/select_cal_trans', [MycartController::class, 'SelectCalTrans']);

Route::post('/confirm_order_cart', [MycartController::class, 'ConfirmOrderCart']);

Route::post('/get_list_myorder', [MyOrderController::class, 'ShowMyOrder']);
Route::post('/get_detail_order', [MyOrderController::class, 'GetDetailOrder']);



Route::get('terms-and-conditions', [PolicyController::class, 'terms'])->name('terms');
Route::get('returns-exchanges', [PolicyController::class, 'returns'])->name('returns');
Route::get('shipping', [PolicyController::class, 'shipping'])->name('shipping');
Route::get('payment', [PolicyController::class, 'payment'])->name('payment');
Route::get('ring-size', [PolicyController::class, 'ringSize'])->name('ring_size');

Route::get('warranty', [PolicyController::class, 'warranty'])->name('warranty');
Route::get('care-card', [PolicyController::class, 'careCard'])->name('care_card');
Route::get('membership', [PolicyController::class, 'membership'])->name('membership');


Route::get('/test_path', function () {
    echo public_path();
    echo '<br/>';
    echo public_path('fonts/THSarabunNew.ttf');
    echo '<br/>';
    echo storage_path('fonts');
    echo '<br/>';
    echo url('') . '/fonts/THSarabunNew.ttf';
});

Route::get('/test_pdf', function () {
    $cart_id  = 9006;
    $data_pdf = help_get_order($cart_id);
    $pdf      = Pdf::loadView('cart.pdf.cart_order', $data_pdf);
    $pdf->setPaper('A4', 'portrait');
    return $pdf->stream();
});

Route::get('/enc', function () {
    $message = '6 ซอย สุขา แขวงหัวหมาก เขตบางกะปิ กทม 10240';
    echo help_encrypt($message);
});

Route::get('/get-product/{barcode}', function ($barcode) {
    $product = DB::table('products')->where('barcode', $barcode)->first();

    if ($product) {
        return response()->json([
            'success' => true,
            'product' => [
                'name'             => $product->name,
                'price'            => $product->price,
                'discounted_price' => $product->price - $product->discount,
            ],
        ]);
    } else {
        return response()->json(['success' => false, 'message' => 'Product not found']);
    }
});
Route::get('/barcode-scanner', [BarcodeController::class, 'showScanner']);
Route::get('/get-product/{barcode}',[BarcodeController::class, 'getProduct']);
// Route::middleware('throttle:60,1')->get('/get-product/{barcode}', 'BarcodeController@getProduct');

// Route::get('/mock-barcode', [BarcodeMockController::class, 'showMockProducts']);