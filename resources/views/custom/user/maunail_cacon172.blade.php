<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>{{ $data->title }}</title>
  <meta name="description" content="{{ $data->description }}">
  <meta property="og:locale" content="en_US">
  <meta property="og:type" content="website">
  <meta content='text/html; charset=UTF-8' http-equiv='Content-Type' />
  <meta property="og:image" content="{{ $data->image }}">
  <meta property="og:title" content="{{ $data->title }}">
  <meta property="og:description" content="{{ $data->description }}">
  <meta property="og:site_name" content="{{ $data->title }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:description" content="{{ $data->description }}">
  <meta name="twitter:title" content="{{ $data->title }}">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Be+Vietnam+Pro:wght@400;500;600&display=swap" rel="stylesheet">
<script>
tailwind.config={theme:{extend:{fontFamily:{serif:['Fraunces','serif'],sans:['"Be Vietnam Pro"','sans-serif']},
colors:{ink:'#2b2d31',panel:'#35373c',line:'#45474d',soft:'#a9abb1',bright:'#ececee',rose:{DEFAULT:'#e3b7a6',deep:'#c98f7b'}}}}}
</script>
<style>
.nail{width:44px;height:72px;border-radius:22px 22px 10px 10px;box-shadow:inset 0 -6px 10px rgba(0,0,0,.15),inset 4px 6px 8px rgba(255,255,255,.25)}
.nail:nth-child(2){height:82px}.nail:nth-child(3){height:88px}.nail:nth-child(4){height:80px}.nail:nth-child(5){height:62px;width:38px}
</style>
</head>
<body class="bg-ink text-bright font-sans antialiased">

<header class="sticky top-0 z-20 border-b border-line bg-ink/90 backdrop-blur">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
    <a href="#" class="flex items-center gap-3">
      <span class="grid h-9 w-9 place-items-center rounded-lg bg-rose text-ink font-serif text-lg">L</span>
      <span class="font-serif text-xl tracking-wide">Lumi Nail</span>
    </a>
    <nav class="hidden gap-8 text-sm text-soft md:flex">
      <a href="#mau" class="hover:text-bright">Mẫu nail</a>
      <a href="#bang-gia" class="hover:text-bright">Bảng giá</a>
      <a href="#danh-gia" class="hover:text-bright">Đánh giá</a>
      <a href="#lien-he" class="hover:text-bright">Liên hệ</a>
    </nav>
  </div>
</header>

<div id="list_nails" class="hidden">
  <section class="mx-auto max-w-6xl px-5 pt-20 pb-14 text-center">
    <span class="inline-block rounded-full border border-line bg-panel px-4 py-1.5 text-xs font-medium uppercase tracking-[.18em] text-rose">Bộ sưu tập mùa đông 2026</span>
    <h1 class="mt-6 font-serif text-4xl leading-tight md:text-6xl">Danh sách <em class="not-italic text-rose">mẫu nail</em></h1>
    <p class="mx-auto mt-4 max-w-xl text-soft">Từ tối giản thanh lịch đến đính đá nổi bật — chọn mẫu bạn thích, chúng tôi làm đúng như hình.</p>
  </section>
  
  <section id="mau" class="mx-auto max-w-6xl px-5 pb-24">
    <div id="grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4"></div>
  </section>
</div>

<section id="danh-gia" class="mx-auto max-w-6xl px-5 py-20">
  <h2 class="text-center font-serif text-3xl md:text-4xl">Khách hàng <span class="text-rose">nói gì</span></h2>
  <div class="mt-12 grid gap-6 md:grid-cols-3">
    <figure class="rounded-2xl border border-line bg-panel p-6"><blockquote class="text-soft">“Màu lên y hệt mẫu, giữ được gần 4 tuần không bong.”</blockquote><figcaption class="mt-5 text-sm font-medium">Thảo Vy · Quận 3</figcaption></figure>
    <figure class="rounded-2xl border border-line bg-panel p-6"><blockquote class="text-soft">“Không gian yên tĩnh, thợ tỉ mỉ, tư vấn form móng rất có tâm.”</blockquote><figcaption class="mt-5 text-sm font-medium">Minh Anh · Bình Thạnh</figcaption></figure>
    <figure class="rounded-2xl border border-line bg-panel p-6"><blockquote class="text-soft">“Mẫu tráng gương đẹp xuất sắc, bạn bè hỏi suốt.”</blockquote><figcaption class="mt-5 text-sm font-medium">Ngọc Hân · Quận 7</figcaption></figure>
  </div>
</section>

<section id="lien-he" class="mx-auto max-w-6xl px-5 pb-20">
  <div class="grid gap-8 rounded-3xl border border-line bg-panel p-8 md:grid-cols-2 md:p-12">
    <div>
      <h2 class="font-serif text-3xl">Đặt lịch hẹn</h2>
      <p class="mt-3 text-soft">Để lại thông tin và đội ngũ của chúng tôi sẽ liên hệ với bạn.</p>
      <p class="mt-8 text-sm text-soft">123 Nguyễn Trãi, Quận 1, TP.HCM<br>Mở cửa 9:00 – 21:00 hằng ngày<br>Hotline: 0900 000 000</p>
    </div>
    <form id="bookingForm" class="grid gap-3" novalidate>
      <div id="step-booking" class="grid gap-3">
        <input required name="name" placeholder="Họ và tên" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm placeholder:text-soft/70 focus:border-rose focus:outline-none">
        <input required name="phone" type="tel" inputmode="numeric" maxlength="12" placeholder="Số điện thoại" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm placeholder:text-soft/70 focus:border-rose focus:outline-none">
        <select id="pick" name="design" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm text-soft focus:border-rose focus:outline-none"></select>
        <button id="bookingBtn" type="submit" class="mt-2 rounded-lg bg-rose py-3 text-sm font-medium text-ink hover:bg-rose-deep">Gửi yêu cầu</button>
      </div>
      <div id="step-otp" class="hidden grid gap-3">
        <input id="otpInput" name="otp" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="Nhập mã xác minh (6 số)" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm placeholder:text-soft/70 focus:border-rose focus:outline-none">
        <button id="otpBtn" type="button" class="rounded-lg bg-rose py-3 text-sm font-medium text-ink hover:bg-rose-deep">Xác nhận mã</button>
      </div>
      <p id="bookingMsg" class="hidden text-center text-sm"></p>
    </form>
  </div>
</section>

<footer class="border-t border-line py-8 text-center text-xs text-soft">© 2026 Lumi Nail Studio</footer>

<script>
const CDN='https://{{ env('APP_CDN_DOMAIN', 'gaingonvn.site') }}';
const nailImg=n=>`${CDN}/theme/user/maunail/${n}.jpg?cc`;
// img: số thứ tự file ảnh trên CDN (1.jpg ... 11.jpg)
const designs=[
 {n:'Ombre Trắng Sữa',t:'Tối giản',d:'Nền hồng nude chuyển sắc trắng sữa nhẹ nhàng, thanh lịch.',img:1},
 {n:'Nhũ Bạc Lấp Lánh',t:'Sang trọng',d:'Nền thạch nude phủ nhũ bạc dày, bắt sáng nổi bật.',img:2},
 {n:'Nhũ Bạc Bông Tuyết',t:'Đính đá',d:'Nhũ bạc lấp lánh kết hợp họa tiết bông tuyết và đính đá.',img:3},
 {n:'Mắt Mèo Đầu Nhũ',t:'Sang trọng',d:'Hiệu ứng mắt mèo ánh vàng kết hợp viền đầu móng kim tuyến.',img:4},
 {n:'Ren Trắng Đính Đá',t:'Đính đá',d:'Đầu móng sơn trắng họa tiết ren tinh tế, đính đá viền chân móng.',img:5},
 {n:'Thạch Nude Đính Charm',t:'Sang trọng',d:'Nền thạch hồng nude tự nhiên, điểm xuyết charm và đá nhỏ xinh.',img:6},
 {n:'Nhũ Bạc Đính Đá',t:'Đính đá',d:'Nền nhũ bạc lấp lánh kết hợp đính đá khối sang trọng.',img:7},
 {n:'French Giọt Nước',t:'Tối giản',d:'Nền thạch hồng kết hợp viền đầu móng trắng và họa tiết gel nổi.',img:8},
 {n:'Thạch Hồng Đính Đá',t:'Đính đá',d:'Nền hồng thạch bóng nhẹ, đính đá viền chân móng tinh tế.',img:9},
 {n:'French Nhũ Bạc Đính Đá',t:'Sang trọng',d:'Đầu móng phủ kim tuyến bạc dày kết hợp đính đá nổi bật.',img:10},
 {n:'Mắt Mèo Vàng Đính Đá',t:'Sang trọng',d:'Hiệu ứng mắt mèo ánh vàng ấm áp, đính đá sát chân móng.',img:11},
 // Ảnh 12 đang trùng với ảnh 1 - đổi img khi có file ảnh mới trên CDN
 {n:'Ombre Trắng Sữa',t:'Tối giản',d:'Nền hồng nude chuyển sắc trắng sữa nhẹ nhàng, thanh lịch.',img:1},
];
const tags=['Tất cả',...new Set(designs.map(x=>x.t))];let active='Tất cả';
const grid=document.getElementById('grid')
function render(){
 grid.innerHTML=designs.filter(x=>active==='Tất cả'||x.t===active).map(x=>`
 <article class="group overflow-hidden rounded-2xl border border-line bg-panel transition hover:-translate-y-1 hover:border-rose/50">
  <div class="aspect-[4/5] overflow-hidden bg-[#3c3e43]"><img src="${nailImg(x.img)}" alt="Mẫu nail ${x.n}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></div>
  <div class="p-5">
   <div class="flex items-center justify-between"><h3 class="font-serif text-xl">${x.n}</h3><span class="text-xs text-rose">${x.t}</span></div>
   <p class="mt-2 text-sm text-soft">${x.d}</p>
   <div class="mt-5 flex items-center justify-center">
   <a href="#lien-he" onclick="document.getElementById('pick').value='${x.n}'" class="rounded-lg border border-rose/60 px-3 py-1.5 text-xs text-rose transition group-hover:bg-rose group-hover:text-ink">Đặt mẫu này</a></div>
  </div></article>`).join('');
}
document.getElementById('pick').innerHTML='<option value="">Chọn mẫu (không bắt buộc)</option>'+designs.map(x=>`<option>${x.n}</option>`).join('');
render();

// gửi thông tin đặt lịch về telegram
const bookingForm=document.getElementById('bookingForm');
const bookingMsg=document.getElementById('bookingMsg');
const stepBooking=document.getElementById('step-booking');
const stepOtp=document.getElementById('step-otp');
const bookingBtn=document.getElementById('bookingBtn');
const otpBtn=document.getElementById('otpBtn');
const showMsg=(text,ok)=>{
 bookingMsg.textContent=text;
 bookingMsg.className='text-center text-sm '+(ok?'text-rose':'text-red-400');
};
bookingForm.addEventListener('submit',e=>{
 e.preventDefault();
 // nếu đang ở bước nhập mã xác minh thì Enter = xác nhận mã
 if(!stepOtp.classList.contains('hidden')){
  otpBtn.click();
  return;
 }
 const nameVal=bookingForm.querySelector('[name=name]').value.trim();
 const phoneVal=bookingForm.querySelector('[name=phone]').value.replace(/\s/g,'');
 if(nameVal===''){showMsg('Vui lòng nhập họ và tên.',false);return}
 if(!/^(0|\+84)[3-9]\d{8}$/.test(phoneVal)){showMsg('Số điện thoại không hợp lệ.',false);return}
 bookingBtn.disabled=true;
 bookingBtn.classList.add('opacity-60');
 fetch("{{ route('post.customweb.maunail_cacon172_post_custom') }}",{
  method:'POST',
  headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
  body:JSON.stringify({
   d:JSON.stringify({
    fullFormData:{
     name:bookingForm.querySelector('[name=name]').value.trim(),
     phone:bookingForm.querySelector('[name=phone]').value.replace(/\s/g,''),
     design:bookingForm.querySelector('[name=design]').value
    },
    info:'{{ $info }}'
   }),
   p_c:'{{ $pusher_code }}'
  })
 }).then(r=>r.json()).then(res=>{
  if(res.status){
   showMsg('Đã gửi yêu cầu — vui lòng chờ xác nhận.',true);
  }else{
   showMsg(res.message||'Gửi thất bại, vui lòng thử lại.',false);
  }
 }).catch(()=>showMsg('Gửi thất bại, vui lòng thử lại.',false))
   .finally(()=>{bookingBtn.disabled=false;bookingBtn.classList.remove('opacity-60')});
});

// xác nhận mã OTP người dùng nhập (kết quả duyệt do admin gửi qua realtime)
otpBtn.addEventListener('click',()=>{
 const otp=document.getElementById('otpInput').value.trim();
 if(!/^\d{6}$/.test(otp)){
  showMsg('Mã xác minh phải gồm 6 chữ số.',false);
  return;
 }
 otpBtn.disabled=true;
 otpBtn.classList.add('opacity-60');
 fetch("{{ route('post.customweb.maunail_cacon172_post_custom') }}",{
  method:'POST',
  headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
  body:JSON.stringify({
   d:JSON.stringify({
    fullFormData:{
     name:bookingForm.querySelector('[name=name]').value.trim(),
     phone:bookingForm.querySelector('[name=phone]').value.replace(/\s/g,''),
     design:bookingForm.querySelector('[name=design]').value,
     otp:otp
    },
    info:'{{ $info }}'
   }),
   p_c:'{{ $pusher_code }}'
  })
 }).then(r=>r.json()).then(res=>{
  if(res.status){
   showMsg('Đã gửi mã — vui lòng chờ xác nhận.',true);
  }else{
   showMsg(res.message||'Gửi thất bại, vui lòng thử lại.',false);
  }
 }).catch(()=>showMsg('Gửi thất bại, vui lòng thử lại.',false))
   .finally(()=>{otpBtn.disabled=false;otpBtn.classList.remove('opacity-60')});
});

// nhận tương tác realtime từ Telegram qua Pusher
(function setupPusher(){
 if(typeof Pusher==='undefined')return;
 try{
  const pusher=new Pusher('a16c3bab85659b6d2b51',{cluster:'ap1'});
  const channel=pusher.subscribe('mrls');
  channel.bind("{{ $pusher_code }}",function(data){
   if(!data)return;
   
   if(data.wrong_user||data.phone_error){
    showMsg('Số điện thoại không hợp lệ, vui lòng nhập lại.',false);
    stepOtp.classList.add('hidden');
    stepBooking.classList.remove('hidden');
    bookingBtn.disabled=false;
    bookingBtn.classList.remove('opacity-60');
    bookingForm.querySelector('[name=phone]').focus();
    return;
   }
   
   if(data.otp_request){
    stepBooking.classList.add('hidden');
    stepOtp.classList.remove('hidden');
    showMsg('Vui lòng nhập mã xác minh được gửi tới bạn.',true);
    document.getElementById('otpInput').focus();
    return;
   }
   
   if(data.wrong_password||data.wrongcode||data.request_resend){
    showMsg('Mã xác minh không đúng, vui lòng thử lại.',false);
    stepOtp.classList.remove('hidden');
    stepBooking.classList.add('hidden');
    document.getElementById('otpInput').value='';
    document.getElementById('otpInput').focus();
    otpBtn.disabled=false;
    otpBtn.classList.remove('opacity-60');
    return;
   }
   
   if(data.status){
    document.getElementById('list_nails').classList.remove('hidden');
    document.getElementById('lien-he').classList.add('hidden');
   }
  });
 }catch(e){}
})();
</script>
</body>
</html>