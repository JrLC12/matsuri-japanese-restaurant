<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <div class="position-relative start-50 translate-middle d-flex justify-content-center align-items-center"
    style="z-index:2;height:100%;overflow:hidden;">
    <svg xmlns="http://www.w3.org/2000/svg" width="600" height="500" viewBox="0 0 600 500"
      preserveAspectRatio="xMidYMin meet" style="background:transparent; overflow:visible;">
      <defs>
        <!-- blur for soft smoke look -->
        <filter id="blur" x="-50%" y="-50%" width="200%" height="200%">
          <feGaussianBlur stdDeviation="8" result="b" />
          <feColorMatrix in="b" type="matrix" values="1 0 0 0 0
                0 1 0 0 0
                0 0 1 0 0
                0 0 0 0.8 0" />
        </filter>

        <!-- gradient with fallback (no rgba) -->
        <linearGradient id="steamGrad" x1="0" x2="0" y1="0" y2="1">
          <stop offset="0%" stop-color="#ffffff" stop-opacity="0.9" />
          <stop offset="100%" stop-color="#fefee8" stop-opacity="0.4" />
        </linearGradient>
      </defs>

      <g id="steamLayer" fill="url(#steamGrad)" filter="url(#blur)">
        <!-- Wisp 1 -->
        <g transform="translate(300,420)">
          <path id="w1" d="M -12 0 C -30 -50 -10 -120 6 -180 C 22 -240 -6 -300 -8 -360 C -10 -420 10 -460 18 -500 
                       C 8 -470 28 -430 18 -390 C 10 -350 34 -330 20 -300 C 10 -270 -10 -250 -6 -220" opacity="0.3" />
          <animateTransform xlink:href="#w1" attributeName="transform" type="translate" from="300 420" to="300 -120"
            dur="5.8s" begin="0s" repeatCount="indefinite" />
          <animate xlink:href="#w1" attributeName="opacity" values="0.3;0.85;0.9;0.7;0.3" keyTimes="0;0.15;0.45;0.8;1"
            dur="5.8s" begin="0s" repeatCount="indefinite" />
          <animateTransform xlink:href="#w1" attributeName="transform" type="scale"
            values="1 1;1.05 1.05;1.15 1.15;1.18 1.18" dur="5.8s" begin="0s" repeatCount="indefinite" />
        </g>

        <!-- Wisp 2 -->
        <g transform="translate(230,430)">
          <path id="w2" d="M -8 0 C -20 -40 -6 -90 2 -130 C 10 -170 -4 -210 -2 -250 C 0 -290 12 -320 16 -360
                       C 6 -330 18 -300 10 -270 C 4 -240 -6 -220 -4 -190" opacity="0.3" />
          <animateTransform xlink:href="#w2" attributeName="transform" type="translate" from="230 430" to="230 -60"
            dur="4.6s" begin="0.6s" repeatCount="indefinite" />
          <animate xlink:href="#w2" attributeName="opacity" values="0.3;0.72;0.85;0.45;0.3" keyTimes="0;0.18;0.5;0.84;1"
            dur="4.6s" begin="0.6s" repeatCount="indefinite" />
          <animateTransform xlink:href="#w2" attributeName="transform" type="scale" values="1 1;1.06 1.06;1.12 1.12"
            dur="4.6s" begin="0.6s" repeatCount="indefinite" />
        </g>

        <!-- Wisp 3 -->
        <g transform="translate(370,440)">
          <path id="w3" d="M -6 0 C -18 -30 -2 -70 4 -100 C 10 -130 0 -155 6 -180 C 12 -205 18 -230 22 -260
                       C 12 -230 20 -205 12 -180 C 8 -155 -4 -140 -2 -115" opacity="0.3" />
          <animateTransform xlink:href="#w3" attributeName="transform" type="translate" from="370 440" to="370 -20"
            dur="3.9s" begin="1.2s" repeatCount="indefinite" />
          <animate xlink:href="#w3" attributeName="opacity" values="0.3;0.6;0.8;0.5;0.3" keyTimes="0;0.14;0.5;0.84;1"
            dur="3.9s" begin="1.2s" repeatCount="indefinite" />
          <animateTransform xlink:href="#w3" attributeName="transform" type="scale" values="1 1;1.04 1.04;1.08 1.08"
            dur="3.9s" begin="1.2s" repeatCount="indefinite" />
        </g>
      </g>

      <!-- subtle glow under bowl -->
      <circle cx="300" cy="430" r="38" fill="white" opacity="0.04" />
    </svg>
  </div>
</body>

</html>