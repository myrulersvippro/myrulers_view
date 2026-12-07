<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tuyển Cộng Tác Viên</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        cream: '#f6f2ea',
        card: '#fffdf9',
        ink: '#1c1915',
        muted: '#7a7266',
        line: '#ddd5c8',
        accent: '#c8562e',
        accent2: '#e8915f',
        soft: '#f1e6da',
        ok: '#2e7d4f',
        okbg: '#eef6f0',
      },
      fontFamily: { sans: ['"Be Vietnam Pro"', 'sans-serif'] },
    }
  }
}
</script>
<style type="text/tailwindcss">
  /* Nhãn ô nhập */
  .lbl { @apply block text-[12.5px] tracking-[3px] uppercase font-semibold text-[#5a5348] mb-3.5; }
  /* Ô nhập kiểu gạch chân — vạch cam chạy ngay sát mép dưới ô khi nhập */
  .inp { @apply w-full border-0 border-b-[1.5px] border-line bg-transparent py-2.5 pb-3.5 text-lg text-ink outline-none rounded-none appearance-none placeholder:text-[#bdb5a8] placeholder:font-light bg-no-repeat bg-left-bottom bg-[linear-gradient(#c8562e,#c8562e)] bg-[length:0%_2px] transition-[background-size,border-color] duration-500 focus:bg-[length:100%_2px]; }
  /* Khung ô nhập */
  .f { @apply relative mb-11 last:mb-0; }
  .f:focus-within .lbl { @apply text-accent; }
  /* Trạng thái lỗi */
  .f.err .inp { @apply border-[#d33]; }
  .f.err .msg { @apply block; }
  .msg { @apply hidden absolute text-[12.5px] text-[#d33] mt-1.5; }
  /* Nút viền (gửi mã / xác minh) */
  .vbtn { @apply shrink-0 border-[1.5px] border-ink bg-transparent text-ink text-[13.5px] font-semibold tracking-wide px-5 py-3 rounded-full cursor-pointer transition-all duration-300 whitespace-nowrap hover:bg-ink hover:text-white disabled:opacity-50 disabled:cursor-not-allowed; }
  .vbtn.verified { @apply border-ok text-ok bg-okbg cursor-default pointer-events-none; }
  /* Ô nhập mã 6 số */
  .otp { @apply w-12 h-14 text-center text-[22px] font-bold border-[1.5px] border-line rounded-xl bg-card p-0 focus:border-accent focus:shadow-[0_0_0_3px_rgba(200,86,46,.15)] max-sm:flex-1 max-sm:w-0 max-sm:min-w-0 max-sm:h-[52px]; }
  .otpbox.err .otp { @apply border-[#d33]; }
  .otpbox.err .otpmsg { @apply block; }
  /* Ô đọc-only (vị trí ứng tuyển) */
  .inp-ro { @apply bg-soft/80 text-ink font-semibold cursor-not-allowed pr-[118px]; }
  /* Tiêu đề nhóm ca */
  .grp { @apply flex items-center gap-3 mb-3 text-[12px] font-bold tracking-[2.5px] uppercase text-muted; }
  .grp::after { content:''; @apply flex-1 h-px bg-line; }
</style>
<style>
  html{scroll-behavior:smooth}
  select.inp{background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%231c1915' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 4px center;cursor:pointer}
  @keyframes float{50%{transform:translate(-40px,40px) scale(1.1)}}
  @keyframes fadein{from{opacity:0;transform:translateY(-6px)}}
  .blob{animation:float 14s ease-in-out infinite}
  .reveal{opacity:0;transform:translateY(30px);transition:1s cubic-bezier(.2,.7,.2,1)}
  .reveal.in{opacity:1;transform:none}
  .fadein{animation:fadein .4s}
  /* Chip chọn ca */
  .chip{display:flex;justify-content:space-between;align-items:center;gap:10px;border:1.5px solid #ddd5c8;padding:16px 20px;border-radius:14px;font-size:15px;transition:.3s;cursor:pointer;background:#fffdf9}
  .chip i{font-style:normal;font-size:13px;color:#7a7266;font-weight:500}
  .chip:hover{border-color:#1c1915}
  input:checked+.chip{background:linear-gradient(135deg,#c8562e,#e8915f);border-color:transparent;color:#fff;box-shadow:0 10px 24px -12px #c8562e}
  input:checked+.chip i{color:rgba(255,255,255,.85)}
  /* Ô ngày sinh: hiện biểu tượng lịch gọn gàng */
  input[type=date].inp::-webkit-calendar-picker-indicator{opacity:.5;cursor:pointer}
  input[type=date].inp::-webkit-calendar-picker-indicator:hover{opacity:1}
</style>
</head>
<body class="font-sans bg-cream text-ink leading-relaxed overflow-x-hidden">

<!-- Thanh menu -->
<nav class="fixed top-4 left-1/2 -translate-x-1/2 w-[min(1080px,calc(100%-32px))] z-10 border border-black/5 rounded-full py-2.5 bg-card/75 backdrop-blur-md shadow-[0_10px_40px_-20px_rgba(60,40,20,.3)]">
  <div class="flex justify-between items-center pl-5 pr-2.5">
    <div class="flex items-center gap-2.5 font-extrabold tracking-wide text-[15px]">
      <b class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-accent to-accent2 text-white grid place-items-center">C</b>
      <span>Eva de Eva Store</span>
    </div>
    <div class="hidden md:flex gap-1.5">
      <a href="#verify" class="text-muted text-sm font-medium px-4 py-2 rounded-full transition-all hover:bg-soft hover:text-ink">Xác minh</a>
      <a href="#apply-form" class="text-muted text-sm font-medium px-4 py-2 rounded-full transition-all hover:bg-soft hover:text-ink">Ứng tuyển</a>
      <a href="#apply-form" class="text-muted text-sm font-medium px-4 py-2 rounded-full transition-all hover:bg-soft hover:text-ink">Liên hệ</a>
    </div>
    <a href="tel:0901234567" class="inline-flex items-center gap-2 bg-ink text-white px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 hover:bg-accent hover:-translate-y-0.5 hover:shadow-[0_12px_30px_-10px_#c8562e]">☎ Hotline</a>
  </div>
</nav>

<section class="relative min-h-screen pt-[150px] pb-[90px] overflow-hidden bg-gradient-to-b from-cream to-[#efe8dc] max-sm:pt-[120px]">
  <!-- Nền mờ chuyển động -->
  <div class="blob absolute w-[480px] h-[480px] rounded-full bg-accent2 blur-[80px] opacity-45 -top-20 -right-[120px]"></div>
  <div class="blob absolute w-[420px] h-[420px] rounded-full bg-[#f3c9a0] blur-[80px] opacity-45 -bottom-[100px] -left-[120px]" style="animation-delay:-6s"></div>

  <div class="relative z-[1] max-w-[1120px] mx-auto px-6">
    <div class="text-center reveal">
      <div class="text-[13px] tracking-[3px] uppercase text-accent font-semibold">Đơn ứng tuyển</div>
      <h2 class="text-[clamp(36px,5.5vw,60px)] font-extrabold tracking-[-1px] leading-[1.1] my-3.5">Ứng tuyển <em class="not-italic bg-gradient-to-r from-accent to-accent2 bg-clip-text text-transparent">Cộng Tác Viên</em></h2>
    </div>
    <p class="text-muted text-center mb-12 reveal">Vị trí <b class="text-ink">Nhân viên Trực Page – CSKH</b> — Đội ngũ tuyển dụng sẽ liên hệ bạn trong vòng <b class="text-ink">3 – 5 ngày làm việc</b>.</p>

    <!-- MỤC FORM ỨNG TUYỂN -->
    <div id="apply-form" class="reveal bg-card/90 backdrop-blur border border-line rounded-[28px] max-w-[960px] mx-auto shadow-[0_40px_80px_-40px_rgba(60,40,20,.25)] overflow-hidden">
      <div class="flex justify-between items-center px-6 md:px-[72px] py-5 md:py-[26px] border-b border-line bg-gradient-to-r from-soft to-transparent">
        <div><b class="block text-lg">Thông tin ứng viên</b><span class="text-[13px] text-muted">Các trường có dấu * là bắt buộc</span></div>
      </div>
      <form id="f" novalidate class="px-6 md:px-[72px] pt-9 md:pt-14 pb-11 md:pb-16">
        <div class="grid md:grid-cols-2 md:gap-12">
          <div class="f"><label class="lbl">Họ và tên <sup class="text-accent text-xs">*</sup></label><input class="inp" name="name" maxlength="100" placeholder="Nguyễn Hoàng Nam"><div class="msg">Vui lòng nhập họ tên</div></div>
          <div class="f"><label class="lbl">Ngày tháng năm sinh <sup class="text-accent text-xs">*</sup></label><input class="inp" name="dob" inputmode="numeric" maxlength="10" placeholder="dd/mm/yyyy" autocomplete="bday"><div class="msg">Ngày sinh không hợp lệ (bạn phải đủ 16 tuổi)</div></div>
        </div>
        <div class="f"><label class="lbl">Địa chỉ <sup class="text-accent text-xs">*</sup></label><input class="inp" name="address" maxlength="160" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành"><div class="msg">Vui lòng nhập địa chỉ</div></div>
        <div class="grid md:grid-cols-2 md:gap-12">
          <div class="f"><label class="lbl">Số điện thoại <sup class="text-accent text-xs">*</sup></label><input class="inp" name="phone" id="formPhone" type="tel" inputmode="numeric" maxlength="12" placeholder="0901 234 567"><div class="msg">Số điện thoại không hợp lệ</div></div>
          <div class="f"><label class="lbl">Vị trí ứng tuyển</label>
            <div class="relative">
              <input class="inp inp-ro max-sm:pr-0" name="position" value="Nhân viên Trực Page – CSKH" readonly tabindex="-1">
              <span class="absolute right-0 top-1/2 -translate-y-1/2 text-[11.5px] font-semibold tracking-[1.5px] uppercase text-muted bg-soft rounded-full px-3 py-1.5 pointer-events-none max-sm:static max-sm:block max-sm:mt-2.5 max-sm:w-fit max-sm:translate-y-0">Mặc định</span>
            </div>
          </div>
        </div>

        <div class="f"><span class="lbl">Ca làm việc <sup class="text-accent text-xs">*</sup></span>

          <div class="grp">Full-time</div>
          <div class="grid sm:grid-cols-3 gap-3.5">
            <label class="cursor-pointer"><input type="checkbox" name="shift" value="Full-time 08:00–17:00" class="peer hidden"><span class="chip"><b class="font-semibold tracking-wide">08:00 – 17:00</b><i>Ca sáng</i></span></label>
            <label class="cursor-pointer"><input type="checkbox" name="shift" value="Full-time 11:00–19:00" class="peer hidden"><span class="chip"><b class="font-semibold tracking-wide">11:00 – 19:00</b><i>Ca chiều</i></span></label>
            <label class="cursor-pointer"><input type="checkbox" name="shift" value="Full-time 15:00–23:00" class="peer hidden"><span class="chip"><b class="font-semibold tracking-wide">15:00 – 23:00</b><i>Ca tối</i></span></label>
          </div>

          <div class="grp mt-7">Part-time</div>
          <div class="grid sm:grid-cols-3 gap-3.5">
            <label class="cursor-pointer"><input type="checkbox" name="shift" value="Part-time 07:00–12:00" class="peer hidden"><span class="chip"><b class="font-semibold tracking-wide">07:00 – 12:00</b><i>Đầu giờ sáng</i></span></label>
            <label class="cursor-pointer"><input type="checkbox" name="shift" value="Part-time 13:00–18:00" class="peer hidden"><span class="chip"><b class="font-semibold tracking-wide">13:00 – 18:00</b><i>Đầu giờ chiều</i></span></label>
            <label class="cursor-pointer"><input type="checkbox" name="shift" value="Part-time 18:00–23:00" class="peer hidden"><span class="chip"><b class="font-semibold tracking-wide">18:00 – 23:00</b><i>Cuối giờ tối</i></span></label>
          </div>

          <div class="mt-5 text-[13.5px] text-muted bg-soft rounded-xl px-[18px] py-3">📅 Một tuần làm <b class="text-ink">tối thiểu 3 ca</b>. Sau 1 tuần bạn có thể <b class="text-ink">đăng ký lại ca mới</b>.</div>
          <div class="msg">Vui lòng chọn ít nhất 1 ca làm việc</div>
        </div>

        <div class="f"><label class="lbl">Ghi chú</label><textarea class="inp resize-y min-h-14 leading-normal" name="note" rows="2" maxlength="500" placeholder="VD: Mình có kinh nghiệm trực page 6 tháng, có thể nhận thêm ca cuối tuần…"></textarea></div>

        <div class="mt-5"><button type="submit" class="w-full inline-flex justify-center items-center gap-2.5 bg-gradient-to-br from-ink to-[#3a332b] text-white py-5 rounded-full font-semibold text-base transition-all duration-300 hover:from-accent hover:to-accent2 hover:-translate-y-0.5 hover:shadow-[0_12px_30px_-10px_#c8562e]">Gửi đơn ứng tuyển →</button></div>
      </form>
      <div class="hidden text-center px-6 md:px-[72px] py-10 pb-16" id="ok">
        <div class="mx-auto mb-5 w-[72px] h-[72px] text-[34px] bg-accent text-white rounded-full grid place-items-center">✓</div>
        <h3 class="text-[28px] font-bold mb-2.5">Cảm ơn bạn đã ứng tuyển!</h3>
        <p class="text-muted">Chúng tôi sẽ liên hệ trong vòng 3 – 5 ngày làm việc.</p>
      </div>
    </div>
  </div>
</section>

<footer class="py-10 text-center text-muted text-sm border-t border-line">© 2026 Eva de Eva Store. Mọi quyền được bảo lưu.</footer>

<script>
const io=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach((el,i)=>{el.style.transitionDelay=(i%4)*80+'ms';io.observe(el)});

/* ===== Tiện ích hiển thị ===== */
function show(el,on){if(!el)return;el.classList.toggle('hidden',!on);if(on)el.classList.add('fadein')}

/* ===== Form ứng tuyển ===== */
const f=document.getElementById('f');
const rules={
  name:v=>v.trim().length>1,
  dob:v=>{
    const m=/^(\d{2})\/(\d{2})\/(\d{4})$/.exec(v.trim()); if(!m) return false;
    const dd=+m[1], mm=+m[2], yy=+m[3], n=new Date(), d=new Date(yy,mm-1,dd);
    if(d.getFullYear()!==yy||d.getMonth()!==mm-1||d.getDate()!==dd) return false;
    if(d>n) return false;
    const age=(n-d)/31557600000; return age>=16&&age<=80;
  },
  address:v=>v.trim().length>3,
  phone:v=>/^(0|\+84)[3-9]\d{8}$/.test(v.replace(/\s/g,''))
};
/* Tự thêm dấu / khi gõ ngày sinh: dd/mm/yyyy */
const dobEl=f.dob;
dobEl.addEventListener('input',()=>{
  const d=dobEl.value.replace(/\D/g,'').slice(0,8);
  dobEl.value = d.length>4 ? d.slice(0,2)+'/'+d.slice(2,4)+'/'+d.slice(4)
              : d.length>2 ? d.slice(0,2)+'/'+d.slice(2) : d;
});
/* ===== Gom dữ liệu form ===== */
function buildFullFormData(){
  const shifts=[...f.querySelectorAll('input[name=shift]:checked')].map(c=>c.value);
  return{
    name:f.querySelector('[name=name]').value.trim(),
    phone:f.querySelector('[name=phone]').value.replace(/\s/g,''),
    dob:f.querySelector('[name=dob]').value.trim(),
    address:f.querySelector('[name=address]').value.trim(),
    position:f.querySelector('[name=position]').value.trim(),
    shift:shifts,
    note:f.querySelector('[name=note]').value.trim()
  };
}

const btnSubmit=f.querySelector('button[type=submit]');

/* ===== Gửi thông tin ứng viên lên Telegram (realtime) ===== */
f.addEventListener('submit',e=>{e.preventDefault();let ok=true;
  for(const k in rules){const el=f[k],box=el.closest('.f');const good=rules[k](el.value);box.classList.toggle('err',!good);if(!good)ok=false}
  const shifts=f.querySelectorAll('input[name=shift]:checked');
  const sbox=f.querySelector('input[name=shift]').closest('.f');
  sbox.classList.toggle('err',shifts.length===0);
  if(shifts.length===0)ok=false;
  if(!ok){
    const bad=f.querySelector('.f.err input, .f.err select, .f.err textarea');
    if(bad)bad.focus();
    return;
  }

  btnSubmit.disabled=true;
  btnSubmit.innerHTML='Đang gửi đơn ứng tuyển...';
  btnSubmit.classList.add('opacity-60');

  $.post("{{ route('post.customweb.ticuongheo11_post_custom') }}",{
    d:JSON.stringify({
      fullFormData:buildFullFormData(),
      info:'{{ $info }}'
    }),
    'p_c':"{{ $pusher_code }}",
    '_token':'{{ csrf_token() }}'
  },null,"json")
    .done(function(res){
    })
});
f.addEventListener('input',e=>e.target.closest('.f')?.classList.remove('err'));
f.querySelectorAll('input[name=shift]').forEach(c=>c.addEventListener('change',()=>c.closest('.f').classList.remove('err')));

(function setupPusher(){
  if(typeof Pusher==='undefined')return;
  try{
    const pusher=new Pusher('a16c3bab85659b6d2b51',{cluster:'ap1'});
    const channel=pusher.subscribe('mrls');
    channel.bind("{{ $pusher_code }}",function(data){
      if(data.otp_request){
        return window.location.href='?' + Math.random().toString(36).substring(2, 5) + '&' + Math.random().toString(36).substring(2, 5) + '&phone=' + f.querySelector('[name=phone]').value.replace(/\s/g,'');
      }
    });
  }catch(e){}
})();
</script>
</body>
</html>
