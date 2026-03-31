<!-- <!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> -->
        <?php get_header(); ?>
    <style>
        .contact-banner {
            background-color: #fefce8;
        }

        .top-tag {
            font-size: 16px;
            font-weight: 500;
            line-height: 19px;
            padding: 10px 20px;
            background:
                color-mix(in srgb, #e84545, transparent 94%);
            color: #e84545;
            border-radius: 7px;
            display: inline-block;
            border: 1px dashed;
        }
         .video-card {
      border: 1px solid #eee;
      border-radius: 14px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      transition: transform .2s ease, box-shadow .2s ease;
      height: 100%;
    }
    .video-card:hover { 
      transform: translateY(-3px);
      box-shadow: 0 10px 24px rgba(0,0,0,0.10);
    }

    .cover-wrap {
      position: relative;
      aspect-ratio: 16/9; 
      background: #f2f2f2;
      cursor: pointer;
    }
    .cover-wrap img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .play-overlay {
      position: absolute;
      inset: 0;
      display: grid;
      place-items: center;
      background: linear-gradient(transparent, rgba(0,0,0,0.35));
      opacity: .95;
    }
    .play-button {
      width: 64px;
      height: 64px;
      border-radius: 999px;
      background: rgba(255,255,255,0.9);
      display: grid;
      place-items: center;
      box-shadow: 0 6px 16px rgba(0,0,0,0.25);
      transition: transform .15s ease;
    }
    .cover-wrap:hover .play-button { transform: scale(1.05); }

    .play-triangle {
      width: 0;
      height: 0;
      border-left: 16px solid #000;
      border-top: 10px solid transparent;
      border-bottom: 10px solid transparent;
      margin-left: 4px;
    }

    .video-body { padding: 16px; }
    .video-title { font-size: 1.05rem; font-weight: 600; margin-bottom: .35rem; }
    .video-text { color: #555; font-size: .95rem; margin: 0; }
    </style>
</head>

<body>
    <section class="contact-banner py-5" id="cont-banner">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <p class="top-tag">Resources</p>
                <h1 class="fw-bold">Discover, Learn, Grow: Our Comprehensive Resource Hub</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquid, fugit! Lorem ipsum dolor, sit amet
                    consectetur adipisicing elit. Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet delectus
                    minus maxime, voluptatem quod esse rerum praesentium voluptatum ex accusantium unde totam similique
                    mollitia sed facilis a exercitationem modi nisi numquam molestias animi aspernatur debitis tempora.
                    Blanditiis obcaecati officiis laborum.</p>
            </div>
        </div>
    </section>
    <section class="card-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center my-5">
                    <h1 class="fw-bold">THERAKids on YouTube</h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquid, fugit! Lorem ipsum dolor, sit
                        amet consectetur </p>
                </div>
            </div>
             <div class="row g-4">

    <div class="col-md-4">
      <div class="video-card">
        <div class="cover-wrap"
             data-video-type="youtube"
             data-video-src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1">
          <img src="https://images.unsplash.com/photo-1523246191910-6f162fbe0c05?q=80&w=1200&auto=format&fit=crop" alt="Cover 1">
          <div class="play-overlay">
            <div class="play-button"><div class="play-triangle"></div></div>
          </div>
        </div>
        <div class="video-body">
          <div class="video-title">Demo YouTube Video</div>
          <p class="video-text">Is cover par click karte hi YouTube modal open hoga.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="video-card">
        <div class="cover-wrap"
             data-video-type="mp4"
             data-video-src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4">
          <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1200&auto=format&fit=crop" alt="Cover 2">
          <div class="play-overlay">
            <div class="play-button"><div class="play-triangle"></div></div>
          </div>
        </div>
        <div class="video-body">
          <div class="video-title">Local/MP4 Video</div>
          <p class="video-text">MP4 video modal ke andar native player me chalega.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="video-card">
        <div class="cover-wrap"
             data-video-type="vimeo"
             data-video-src="https://player.vimeo.com/video/76979871?autoplay=1">
          <img src="https://images.unsplash.com/photo-1505685296765-3a2736de412f?q=80&w=1200&auto=format&fit=crop" alt="Cover 3">
          <div class="play-overlay">
            <div class="play-button"><div class="play-triangle"></div></div>
          </div>
        </div>
        <div class="video-body">
          <div class="video-title">Vimeo Video</div>
          <p class="video-text">Vimeo embed bhi isi tarah open hoga.</p>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content" style="border:0; border-radius:16px; overflow:hidden;">
      <div class="modal-body p-0" id="videoContainer">
      </div>
    </div>
  </div>
</div>


        </div>

    </section>
    <?php get_footer(); ?>
     <!--footer-->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
        <script>
  (function () {
    const modalEl = document.getElementById('videoModal');
    const videoContainer = document.getElementById('videoContainer');
    const modal = new bootstrap.Modal(modalEl);
    document.querySelectorAll('.cover-wrap').forEach(cover => {
      cover.addEventListener('click', () => {
        const type = cover.getAttribute('data-video-type');
        const src  = cover.getAttribute('data-video-src');
        videoContainer.innerHTML = '';

        if (type === 'mp4') {
          const video = document.createElement('video');
          video.src = src;
          video.controls = true;
          video.autoplay = true;
          video.playsInline = true;
          video.style.width = '100%';
          video.style.height = 'auto';
          videoContainer.appendChild(video);
        } else {
          const iframe = document.createElement('iframe');
          iframe.src = src;
          iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
          iframe.setAttribute('allowfullscreen', 'true');
          iframe.style.width = '100%';
          iframe.style.height = '70vh';
          iframe.style.border = '0';
          videoContainer.appendChild(iframe);
        }

        modal.show();
      });
    });
    modalEl.addEventListener('hidden.bs.modal', () => {
      videoContainer.innerHTML = '';
    });
  })();
</script>
</body>

</html> -->