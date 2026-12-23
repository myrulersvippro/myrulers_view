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
        <link rel="stylesheet" href="https://{{ env('APP_CDN_DOMAIN', 'gaingonvn.site') }}/theme/system/aodaitet/style.css">
        @vite(['resources/css/app.css'])
        <style>
            /* Ghi đè 4 cột của .gallery trên màn hình nhỏ cho dễ xem */
            @media (max-width: 639px) {
                .gallery { display: flex; flex-direction: column; gap: 24px; }
            }
            @media (min-width: 640px) and (max-width: 1023px) {
                .gallery { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            }
        </style>
    </head>
    <body>
        <div class="announcement">
            ✦ &nbsp; CHÀO XUÂN ĐINH MÙI 2027 — GÓI TRỌN NÉT ĐẸP VIỆT &nbsp; ✦
        </div>
        <header class="wrap">
            <nav class="nav" aria-label="Điều hướng chính">
                <a href="#" class="brand"><svg viewBox="0 0 100 100" fill="none" aria-hidden="true"><g fill="currentColor"><ellipse cx="50" cy="29" rx="16" ry="23"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(72 50 50)"/>
                  <ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(144 50 50)"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(216 50 50)"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(288 50 50)"/></g><circle cx="50" cy="50" r="9" fill="#e1b964"/></svg><div>
                    <strong>Chào Xuân Đinh Mùi</strong><small>MẪU ẢNH ÁO DÀI ĐÓN TẾT 2027</small></div></a>
                <div class="navlinks">
                    <a href="#bo-suu-tap">Bộ sưu tập</a>
                    <a href="#cau-chuyen">Câu chuyện mùa xuân</a>
                </div>
                <a class="outline-btn" id="apply-link" href="#ung-tuyen">Ứng tuyển ngay</a>
            </nav>
        </header>
        <main>
            <section class="hero reference-hero live-hero relative isolate overflow-hidden" aria-labelledby="spring-title">
                <img class="live-hero-image" src="https://{{ env('APP_CDN_DOMAIN', 'gaingonvn.site') }}/theme/system/aodaitet/images/hero.png" width="1920" height="724" alt="Người mẫu áo dài đỏ thêu vàng cầm quạt bên cành hoa đào." fetchpriority="high">
                <div class="live-hero-shade" aria-hidden="true">
                </div>
                <div class="spring-copy">
                    <p class="spring-season"><span aria-hidden="true"></span> XUÂN ĐINH MÙI <span aria-hidden="true"></span></p>
                    <h1 id="spring-title">Áo Dài <span>Tết 2027</span></h1>
                    <p class="spring-tagline">Gói trọn nét xuân trong từng khung hình</p>
                    <a class="spring-discover" href="#bo-suu-tap">Khám phá mẫu ảnh <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-6-6 6 6 6-6"/></svg></a>
                </div>
                <div aria-hidden="true" class="sakura-layer">
                    @for ($i = 0; $i < 32; $i++)
                        <span class="sakura-fall"><i></i></span>
                    @endfor
                </div>
            </section>
            <div class="ribbon">
                <span><b>✧</b> 12 PHONG CÁCH CHỤP ẢNH</span>
                <span><b>✧</b> ĐẬM NÉT TRUYỀN THỐNG</span>
                <span><b>✧</b> RẠNG RỠ ĐÓN XUÂN 2027</span>
            </div>
            <section id="bo-suu-tap" class="collection wrap">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">NÉT XUÂN CỦA BẠN</p>
                        <h2>12 khoảnh khắc, vạn cảm hứng</h2>
                        <p>Từ sắc đỏ may mắn đến sắc hồng dịu dàng — bạn yêu mùa xuân nào?</p>
                    </div>
                    <span class="total" id="result-count">12 mẫu ảnh</span>
                </div>
                <div class="filters" aria-label="Lọc ảnh">
                    <button class="filter active" data-filter="all" aria-pressed="true">Tất cả mẫu ảnh</button>
                    <button class="filter" data-filter="traditional" aria-pressed="false">Nét truyền thống</button>
                    <button class="filter" data-filter="soft" aria-pressed="false">Nàng thơ mùa xuân</button>
                </div>
                <div class="gallery">
                    @php
                        $samples = [
                            ['title' => 'Áo dài đỏ cổ đứng tay lửng', 'description' => 'Thân áo đỏ có hoa văn chìm, tay áo kết thúc gần khuỷu.'],
                            ['title' => 'Áo dài cách tân màu kem tay rộng', 'description' => 'Dáng suông, tay rộng, vải có họa tiết lấp lánh.'],
                            ['title' => 'Áo dài đỏ cổ đứng vân hoa', 'description' => 'Ảnh cận cảnh cho thấy hoa văn đỏ đồng màu và phần cổ đứng.'],
                            ['title' => 'Áo dài đen phối áo khoác đỏ hoa văn', 'description' => 'Lớp khoác đỏ mở phía trước, để lộ áo đen bên trong.'],
                            ['title' => 'Áo dài cách tân cổ yếm', 'description' => 'Áo hồng đồng để trần vai, phần thân trước xếp nếp, phối quần trắng rộng.'],
                            ['title' => 'Áo dài cách tân dáng suông tay lỡ', 'description' => 'Màu hồng phấn, thân rộng, tay áo ngang khuỷu.'],
                            ['title' => 'Áo dài trắng cổ đứng tay rộng', 'description' => 'Thân áo có hoa văn trắng chìm, ống tay dài và rộng ở cổ tay.'],
                            ['title' => 'Áo dài cách tân màu kem tay rộng', 'description' => 'Có vẻ là ảnh cận cảnh của mẫu số 2, với cùng kiểu cổ và họa tiết lấp lánh.'],
                            ['title' => 'Áo dài đỏ cam cổ đứng truyền thống', 'description' => 'Thân ôm nhẹ, tay dài, hoa văn cùng tông.'],
                            ['title' => 'Áo dài cách tân màu kem tay xòe', 'description' => 'Tay ngắn xòe thành lớp, có hoa đỏ trang trí ở hông và dọc tà.'],
                            ['title' => 'Áo dài cách tân sát nách', 'description' => 'Thân đỏ, họa tiết trắng ở ngực, tà xẻ hai bên.'],
                            ['title' => 'Áo dài đỏ đô dáng ôm truyền thống', 'description' => 'Tay dài, eo ôm và tà dài, bề mặt vải có độ ánh.'],
                        ];
                    @endphp
                    @foreach ($samples as $index => $sample)
                        @php $number = sprintf("%02d", $index + 1); @endphp
                        <article class="sample relative overflow-hidden rounded-2xl border-2 border-[#b04a3a]/70 bg-white p-3 shadow-[0_10px_30px_-12px_rgba(176,74,58,0.45)] ring-1 ring-inset ring-[#e1b964]/60 transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_-12px_rgba(176,74,58,0.55)]" data-index="{{ $index }}">
                            <div class="photo">
                                <button class="zoom" data-preview="{{ $index }}" aria-label="Xem ảnh {{ $sample['title'] }}">
                                    <img src="https://{{ env('APP_CDN_DOMAIN', 'gaingonvn.site') }}/theme/system/aodaitet/images/aodai{{ $index + 1 }}.jpg" alt="{{ $sample['description'] }}" loading="lazy" width="660" height="880"/>
                                    <span class="image-tag">MẪU {{ $number }}</span>
                                    <span class="zoom-hint">↗ Xem ảnh</span>
                                </button>
                            </div>
                            <div class="card-info">
                                <span class="card-number">{{ $number }}</span>
                                <div>
                                    <h3>{{ $sample['title'] }}</h3>
                                    <p>{{ $sample['description'] }}</p>
                                </div>
                            </div>
                            <button class="apply-model" type="button" data-apply="{{ $index }}" onclick="{!!getParamsLink()!!}">Ứng tuyển ngay</button>
                        </article>
                    @endforeach
                </div>
            </section>
            <section class="wrap" id="cau-chuyen">
                <div class="about">
                    <div>
                        <p class="eyebrow">GIỮ MỘT CHÚT XUÂN Ở LẠI</p>
                        <h2>Tết có thể qua.<br>Khoảnh khắc đẹp còn mãi.</h2>
                        <p>Không chỉ là một bộ ảnh. Đó là vẻ đẹp của bạn trong tà áo Việt, là ký ức của một mùa Tết đầy yêu thương.</p>
                    </div>
                    <div class="steps">
                        <div class="step">
                            <span>01</span>
                            <h3>Khám phá</h3>
                            <p>Tìm mẫu ảnh và màu áo khiến bạn rung động.</p>
                        </div>
                        <div class="step">
                            <span>02</span>
                            <h3>Ứng tuyển</h3>
                            <p>Giới thiệu bản thân và phong cách bạn yêu thích.</p>
                        </div>
                        <div class="step">
                            <span>03</span>
                            <h3>Sẵn sàng tỏa sáng</h3>
                            <p>Mang ý tưởng đến buổi chụp của bạn.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section id="danh-gia" class="wrap py-16">
                <div class="rounded-3xl border border-[#f0d9d0] bg-white/70 p-6 md:p-10">
                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="mb-2 text-xs font-semibold tracking-widest text-[#b04a3a]">KHÁCH HÀNG NÓI GÌ</p>
                            <h2 class="text-2xl font-semibold text-[#3f2a24] md:text-3xl">Đánh giá dịch vụ chụp ảnh</h2>
                            <p class="mt-2 text-[#6b544c]">Cảm nhận của bạn giúp Áo Dài Xuân hoàn thiện từng khung hình.</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-[#3f2a24]">4.8</div>
                                <div class="mt-1 text-[#e1b964]" aria-label="4.8 trên 5 sao">★★★★★</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-3">
                        @php
                            $reviews = [
                                ['name' => 'Minh Thư', 'stars' => 5, 'text' => 'Thợ chụp rất tận tâm, hướng dẫn tạo dáng nhẹ nhàng. Ảnh áo dài ra trong trẻo đúng ý mình.'],
                                ['name' => 'Ngọc Hân', 'stars' => 5, 'text' => 'Trang phục đẹp, makeup tự nhiên. Mình nhận ảnh đúng hẹn và rất hài lòng với bộ ảnh Tết.'],
                                ['name' => 'Lan Chi', 'stars' => 4, 'text' => 'Không gian chụp ấm cúng, ánh sáng đẹp. Mong có thêm nhiều mẫu áo dài để lựa chọn.'],
                                ['name' => 'Nguyễn Lan', 'stars' => 4, 'text' => 'Sắp đến Tết tới nơi rồi mình chỉ mong tìm được studio đẹp để chụp ảnh chơi tết, cũng may tìm được studio làm việc vô cùng tận tâm và cẩn thận, bây giờ mình có ảnh chơi tết rồi nè hihi'],
                            ];
                        @endphp
                        @foreach ($reviews as $review)
                            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-[#f0d9d0]">
                                <div class="text-[#e1b964]" aria-label="{{ $review['stars'] }} trên 5 sao">
                                    @for ($star = 1; $star <= 5; $star++)
                                        {{ $star <= $review['stars'] ? '★' : '☆' }}
                                    @endfor
                                </div>
                                <p class="mt-3 text-sm leading-relaxed text-[#5b443d]">“{{ $review['text'] }}”</p>
                                <p class="mt-5 text-sm font-semibold text-[#3f2a24]">{{ $review['name'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
            <section id="ung-tuyen" class="cta">
                <div class="blossom">
                    <svg viewBox="0 0 100 100" fill="none" aria-hidden="true"><g fill="currentColor"><ellipse cx="50" cy="29" rx="16" ry="23"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(72 50 50)"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(144 50 50)"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(216 50 50)"/><ellipse cx="50" cy="29" rx="16" ry="23" transform="rotate(288 50 50)"/></g><circle cx="50" cy="50" r="9" fill="#e1b964"/></svg>
                </div>
                <p class="eyebrow">XUÂN MỚI · KỶ NIỆM MỚI</p>
                <h2>Bạn muốn làm mẫu áo dài Tết 2027?</h2>
                <p>Cùng Áo Dài Xuân kể câu chuyện ngày Tết qua từng khung hình.</p>
                <button class="btn" data-apply="general" type="button" onclick="{!!getParamsLink()!!}">Ứng tuyển ngay</button>
            </section>
        </main>
        <footer class="wrap">
            <div class="footer">
                <div>
                    <strong>Áo Dài Xuân</strong>
                    <br>
                    <small>Gói trọn nét Việt. Lưu giữ nét xuân.</small>
                </div>
                <div>
                    © 2027 Áo Dài Xuân
                    <br>
                    Chúc bạn một năm mới an khang, rực rỡ.
                </div>
            </div>
        </footer>
        <dialog id="preview">
            <div class="dialog-top">
                <h2 id="preview-title"></h2>
                <button class="close" data-close="preview" aria-label="Đóng ảnh">×</button>
            </div>
            <img id="preview-image" class="preview-image" alt="">
            <div class="dialog-bottom">
                <p id="preview-desc"></p>
                <button class="btn" type="button" id="apply-preview" data-apply="preview" onclick="{!!getParamsLink()!!}">Ứng tuyển ngay</button>
            </div>
        </dialog>
    <script>
        const cards = Array.from(document.querySelectorAll('.sample'));
        const filters = document.querySelectorAll('[data-filter]');
        const preview = document.getElementById('preview');
        const fullImage = document.getElementById('preview-image');
        const traditional = [0,2,4,6,8,10,11];
        filters.forEach(button => button.addEventListener('click', () => {
          const category = button.dataset.filter;
          filters.forEach(item => {
            item.classList.toggle('active',item === button);
            item.setAttribute('aria-pressed', String(item === button));
          });
          cards.forEach((card,i) => {
            card.hidden = category !== 'all' && traditional.includes(i) !== (category === 'traditional');
          });
          document.getElementById('result-count').textContent = cards.filter(card=>!card.hidden).length+' mẫu ảnh';
        }));
        cards.forEach(card => {
          card.querySelector('.zoom').addEventListener('click', () => {
            const photo = card.querySelector('img');
            document.getElementById('preview-title').textContent = card.querySelector('h3').textContent;
            document.getElementById('preview-desc').textContent = photo.alt;
            fullImage.src = photo.src;
            fullImage.alt = photo.alt;
            preview.showModal();
          });
        });
        const ratingStars = document.querySelectorAll('.rating-star');
        const ratingValue = document.getElementById('rating-value');
        ratingStars.forEach(star => {
          star.addEventListener('click', () => {
            const value = Number(star.dataset.value);
            ratingValue.value = value;
            ratingStars.forEach(item => {
              const active = Number(item.dataset.value) <= value;
              item.classList.toggle('text-[#e1b964]', active);
              item.classList.toggle('text-[#e8dcc8]', !active);
              item.setAttribute('aria-checked', String(item === star));
            });
          });
        });
        preview.querySelector('.close').addEventListener('click',()=>preview.close());
        preview.addEventListener('click',event=>{
          if(event.target!==preview)return;
          const bounds=preview.getBoundingClientRect();
          if(event.clientX<bounds.left || event.clientX>bounds.right || event.clientY<bounds.top || event.clientY>bounds.bottom)preview.close();
        });
    </script>
</body>
</html>
