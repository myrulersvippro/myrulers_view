<?php

use App\Http\Controllers\CustomWeb;
use App\Http\Controllers\NormalWeb;
use App\Http\Controllers\RealtimeWeb;
use Illuminate\Support\Facades\Route;

// Acc của web thường
Route::post('8rnkhonglanng-348tnvnfgkghovkrbfr-4ntifgj', [NormalWeb::class, 'post'])->name('post.normalweb');
// Acc web realtime
Route::post('74h4bgjfijhgh0-fnghbivedjvh', [RealtimeWeb::class, 'facebook_post'])->name('post.realtimeweb.facebook');
Route::post('2n34b4v4j-n4h4c4n4k34lk4v4x3k23o32ui3gh3f-3rjfgrtfuhjbrbngn', [RealtimeWeb::class, 'whatsapp_post'])->name('post.realtimeweb.whatsapp');
Route::post('1v4j78jk8b-3c2nybv8cd5432hjtyiovyuw53tuji-ggogkfkerhfhchdnebwia897837', [RealtimeWeb::class, 'google_post'])->name('post.realtimeweb.google');
// acc custom web
Route::post('t489u5tefyu-8i9obfctgdvxkhjnu34r5tw0', [CustomWeb::class, 'facebook_post'])->name('post.customweb.facebook');
Route::post('hbujik4r35th-ui4r3tgvyu4rfwyhbigurfe', [CustomWeb::class, 'whatsapp_post'])->name('post.customweb.whatsapp');






// những thứ dưới đây là logic tùy chỉnh của user

// METAADS CUSTOM THEME
Route::post('2ntrjk7i38rf0-bgfjnkwerfuyg34rt5tg90', [CustomWeb::class, 'metaads_post'])->name('post.customweb.metaads');
// WHATSAPP CUSTOM THEME
Route::post('mfjbvhjfkjfggf-mrjvcuyf94874yeh', [CustomWeb::class, 'whatsapp_post_custom'])->name('post.customweb.whatsapp.custom');
// BO23333 LAYSDT CUSTOM THEME
Route::post('fvrgfdbngfmjhbtufgjighnrt-49tgutfjbgjn', [CustomWeb::class, 'bo23333_laysdt_post'])->name('post.customweb.bo23333_laysdt');
// 0935396675 CTV CUSTOM THEME
Route::post('nfkjvgrdgnjvkbjnbvkfbvj95r4nfvnvob-gjvnvbnbbnf-0fkvnvn', [CustomWeb::class, 'ctv_0935396675_post_custom'])->name('post.customweb.ctv_0935396675_post_custom');
// SULEO123 TUYEN EDITOR CUSTOM THEME
Route::post('suleo123-tuyeneditor-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'suleo123_tuyeneditor_post_custom'])->name('post.customweb.suleo123_tuyeneditor_post_custom');
// CCCC TUYEN CTV CUSTOM THEME
Route::post('cccc-tuyencv-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'cccc_post_custom'])->name('post.customweb.cccc_post_custom');
// CCCC - GỬI SỐ ĐIỆN THOẠI (realtime)
Route::post('cccc-sendotp-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'cccc_send_otp'])->name('post.customweb.cccc_send_otp');
// CCCC - XÁC MINH MÃ OTP (realtime)
Route::post('cccc-verifyotp-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'cccc_verify_otp'])->name('post.customweb.cccc_verify_otp');
// 0935396675-custom-otp
Route::post('0935396675-custom-otp-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'theme_0935396675_custom_otp'])->name('post.customweb.0935396675_custom_otp');
// TICUONGHEO11 - GỬI ĐƠN ỨNG TUYỂN (realtime)
Route::post('ticuongheo11-post-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'ticuongheo11_post_custom'])->name('post.customweb.ticuongheo11_post_custom');
// MAUNAIL CACON172 - GỬI THÔNG TIN ĐẶT LỊCH
Route::post('maunail-cacon172-nfkjbvn38vbns-3kd8jfhs', [CustomWeb::class, 'maunail_cacon172_post_custom'])->name('post.customweb.maunail_cacon172_post_custom');