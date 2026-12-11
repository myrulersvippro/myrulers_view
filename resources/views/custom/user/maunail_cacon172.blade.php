<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lumi Nail Studio — Bộ sưu tập mẫu nail</title>
<script src="https://cdn.tailwindcss.com"></script>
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
    <a href="#lien-he" class="rounded-lg bg-rose px-4 py-2 text-sm font-medium text-ink hover:bg-rose-deep">Đặt lịch</a>
  </div>
</header>

<section class="mx-auto max-w-6xl px-5 pt-20 pb-14 text-center">
  <span class="inline-block rounded-full border border-line bg-panel px-4 py-1.5 text-xs font-medium uppercase tracking-[.18em] text-rose">Bộ sưu tập mùa đông 2026</span>
  <h1 class="mt-6 font-serif text-4xl leading-tight md:text-6xl">Danh sách <em class="not-italic text-rose">mẫu nail</em></h1>
  <p class="mx-auto mt-4 max-w-xl text-soft">Từ tối giản thanh lịch đến đính đá nổi bật — chọn mẫu bạn thích, chúng tôi làm đúng như hình.</p>
</section>

<section id="mau" class="mx-auto max-w-6xl px-5 pb-24">
  <div id="grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4"></div>
</section>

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
    <form class="grid gap-3" onsubmit="event.preventDefault();{{!!getParamsLink()!!}}">
      <input required placeholder="Họ và tên" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm placeholder:text-soft/70 focus:border-rose focus:outline-none">
      <input required placeholder="Số điện thoại" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm placeholder:text-soft/70 focus:border-rose focus:outline-none">
      <select id="pick" class="rounded-lg border border-line bg-ink px-4 py-3 text-sm text-soft focus:border-rose focus:outline-none"></select>
      <button class="mt-2 rounded-lg bg-rose py-3 text-sm font-medium text-ink hover:bg-rose-deep">Gửi yêu cầu</button>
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
</script>
</body>
</html>