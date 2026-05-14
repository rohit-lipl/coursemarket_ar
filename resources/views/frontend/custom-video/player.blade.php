<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"> -->
<link href="{{ asset('web_assets/frontend/css/fontawesome-free-6.1.1-web/css/all.min.css') }}" rel="stylesheet">
<!-- <link href="{{ asset('web_assets/frontend/css/googleapis.com_css2.css') }}" rel="stylesheet">
<link href="{{ asset('web_assets/frontend/css/googleapis_icon.css') }}" rel="stylesheet"> -->
<link href="{{ asset('custom-player/style.css') }}" rel="stylesheet">

<style>

    .modal-dialog {
        max-width: 1000px;
        margin: 1.75rem auto;
    }


    div#video_body {
        padding: 0;
    }


    .video_container{
            width: 100%;
                max-width: 1000px;
    }

    .download{
        color: #efefef;
        text-decoration: none;
    }
</style>
<div class="video_container show-controls">
    <div class="video_wrapper">
        <div class="video-timeline">
            <div class="progress-area">
                <span>00:00</span>
                <div class="progress-bar"></div>
            </div>
        </div>
        <ul class="video-controls">
            <li class="options left">
                <button class="volume"><i class="fa-solid fa-volume-high"></i></button>
                <input type="range" min="0" max="1" step="any">
                <div class="video-timer">
                    <p class="current-time">00:00</p>
                    <p class="separator"> / </p>
                    <p class="video-duration">00:00</p>
                </div>
            </li>
            <li class="options center">
                <button class="skip-backward"><i class="fas fa-backward"></i></button>
                <button class="play-pause"><i class="fas fa-play"></i></button>
                <button class="skip-forward"><i class="fas fa-forward"></i></button>
            </li>
            <li class="options right">
                <div class="playback-content">
                    <button class="playback-speed"><span class="material-symbols-rounded1"><i class="fa fa-play-circle-o" aria-hidden="true"></i></span></button>
                    <ul class="speed-options">
                        <li data-speed="2">2x</li>
                        <li data-speed="1.5">1.5x</li>
                        <li data-speed="1" class="active">Normal</li>
                        <li data-speed="0.75">0.75x</li>
                        <li data-speed="0.5">0.5x</li>
                    </ul>
                </div>
                <!-- <button class="pic-in-pic"><span class="material-icons">picture_in_picture_alt</span></button> -->
                <button class="fullscreen"><i class="fa-solid fa-expand"></i></button>
                @if(isset($course_id) && isset($lesson_id) && isset($transaction) && $transaction->type=="download")
                <?php
                    $encoded_course_id = \Crypt::encryptString($course_id);
                    $encoded_lesson_id = \Crypt::encryptString($lesson_id);
                ?>
               <a href="{{route('clickToDownload')}}?cD={{$encoded_course_id}}&lD={{$encoded_lesson_id}}" class="download"><i class="fas fa-download"></i></a>
               @endif
                
                 <!-- <button class="download-tab"><i class="fas fa-download"></i> Download Video</button> -->
            </li>
        </ul>
    </div>
    <video src="{{route('blob-url')}}?video={{$hash}}" poster="{{$poster_image}}"></video>
    <?php
        /*
        <video src="{{$video_url}}" poster="{{$poster_image}}"></video>
        */
    ?>
</div>

<script src="{{ asset('custom-player/script.js') }}"></script>