const itemsData = [
  {
    title: "Shrimp & Vegetable Tempura",
    price: "₱320.00",
    desc: "Tasty tempura and rice featuring lightly battered shrimp and seasonal vegetables, deep-fried to golden perfection in sesame oil. Served over a bed of steamed Japanese short-grain rice with a warm tentsuyu dipping sauce infused with dashi and mirin.",
    img: "assets/images/item1.png",
  },
  {
    title: "Tonkotsu Ramen with Ajitsuke Tamago",
    price: "₱480.00",
    desc: "Savory ramen with egg, slow-simmered for 18 hours using pork bones and kombu to create a rich, creamy tonkotsu broth. Topped with chashu pork, wood ear mushrooms, nori, scallions, and a perfectly marinated ajitsuke tamago (soft-boiled soy-marinated egg).",
    img: "assets/images/item2.png",
  },
  {
    title: "Premium Sushi Platter",
    price: "₱2,500.00",
    desc: "Delicious premium sushi crafted with the finest imported tuna, fresh salmon, and hand-pressed sushi rice seasoned with aged vinegar. Served with house-made wasabi, pickled ginger, and a delicate soy reduction for an unforgettable umami experience.",
    img: "assets/images/item3.png",
  },
  {
    title: "Yakitori Chicken Skewers",
    price: "₱180.00",
    desc: "Yakitori skewers grilled over binchotan charcoal for authentic smoky flavor. Each skewer features free-range chicken thigh glazed with our house tare sauce—sweet, savory, and slightly caramelized. Served with a hint of yuzu kosho for a citrusy kick.",
    img: "assets/images/item4.png",
  },
  {
    title: "Mochi Dango Dessert",
    price: "₱150.00",
    desc: "Sweet dango dessert—three chewy mochi dumplings skewered and brushed with warm, house-made anko (red bean paste) and kinako (roasted soybean flour). A nostalgic Japanese treat that delivers comfort in every bite, best enjoyed with a cup of matcha.",
    img: "assets/images/item5.png",
  },
  {
    title: "Classic Bento Box",
    price: "₱220.00",
    desc: "Classic bento box offering a balanced harmony of flavors: teriyaki-glazed fish, tamagoyaki (sweet rolled omelet), simmered vegetables, pickled daikon, and miso soup—all neatly arranged in a traditional lacquered box for an elegant dining experience.",
    img: "assets/images/item6.png",
  },
];

const belt = document.getElementById("belt");
const conveyorWrap = document.getElementById("conveyorWrap");

let currentRotation = 0;
let autoRotateTween = null;
let idleTimer = null;
let lastActiveIndex = -1; // ilagay mo ito sa taas, kasama ng ibang global variables
const n = itemsData.length;

function positionItems() {
  const items = document.querySelectorAll(".belt-item");
  const radius = conveyorWrap.clientWidth * 0.4;
  items.forEach((el, idx) => {
    const angle = (360 / n) * idx + currentRotation;
    const rad = (angle - 90) * (Math.PI / 180);
    const x = Math.cos(rad) * radius;
    const y = Math.sin(rad) * radius;
    el.style.transform = `translate(${x}px, ${y}px) rotate(${-angle}deg)`;
  });
}

function updateActiveItem() {
  let closest = { idx: 0, diff: 999 };
  document.querySelectorAll(".belt-item").forEach((el, i) => {
    const rect = el.getBoundingClientRect();
    const wrapRect = conveyorWrap.getBoundingClientRect();
    const centerY = wrapRect.bottom - 20;
    const diff = Math.abs(rect.top + rect.height / 2 - centerY);
    if (diff < closest.diff) closest = { idx: i, diff };
  });

  // ✅ Tanggalin ang early return base sa src — gamitin ang index
  const d = itemsData[closest.idx];

  // Update text content
  document.getElementById("itemTitle").textContent = d.title;
  document.getElementById("itemPrice").textContent = d.price;
  document.getElementById("itemDesc").textContent = d.desc;
  document.getElementById("itemImage").src = d.img;

  document.getElementById("itemTitleDesktop").textContent = d.title;
  document.getElementById("itemPriceDesktop").textContent = d.price;
  document.getElementById("itemDescDesktop").textContent = d.desc;

  // ✅ I-animate ang desktop image KAPAG NAGBAGO ANG INDEX
  if (closest.idx !== lastActiveIndex) {
    const desktopImg = document.getElementById("itemImageDesktop");
    const newSrc = d.img;

    gsap.to(desktopImg, {
      duration: 0.35,
      x: -100,
      opacity: 0,
      ease: "power2.in",
      onComplete: () => {
        desktopImg.src = newSrc;
        gsap.set(desktopImg, { x: 100, opacity: 0 });
        gsap.to(desktopImg, {
          duration: 0.45,
          x: 0,
          opacity: 1,
          ease: "power2.out",
        });
      },
    });

    lastActiveIndex = closest.idx; // i-update ang last index
  }

  // Highlight active belt item
  document.querySelectorAll(".belt-item").forEach((el, i) => {
    const img = el.querySelector("img");
    if (i === closest.idx) {
      img.style.filter = "drop-shadow(0 0 15px rgba(220, 53, 69, 0.8))";
      img.style.transform = "scale(1.15)";
    } else {
      img.style.filter = "drop-shadow(0 6px 10px rgba(0, 0, 0, 0.45))";
      img.style.transform = "scale(1)";
    }
  });
}

function startAutoRotate() {
  if (autoRotateTween) autoRotateTween.kill();
  autoRotateTween = gsap.to(
    {},
    {
      duration: 10,
      repeat: -1,
      ease: "none",
      onUpdate: () => {
        currentRotation += 0.1; // adjust speed here
        gsap.set(belt, { rotation: currentRotation });
        positionItems();
        updateActiveItem();
      },
    }
  );
}

function pauseAutoRotate() {
  if (autoRotateTween) autoRotateTween.pause();
}

function resumeAutoRotate() {
  if (autoRotateTween) autoRotateTween.resume();
}

function resetIdleTimer() {
  clearTimeout(idleTimer);
  idleTimer = setTimeout(() => {
    resumeAutoRotate();
  }, 10000); // 10 seconds idle before auto-rotate resumes
}

function init() {
  positionItems();
  updateActiveItem();

  gsap.registerPlugin(Draggable);

  const drag = Draggable.create(belt, {
    type: "rotation",
    throwResistance: 400,
    onPress: () => {
      pauseAutoRotate();
      clearTimeout(idleTimer);
    },
    onDrag: update,
    onThrowUpdate: update,
    onRelease: resetIdleTimer,
  })[0];

  function update() {
    currentRotation = drag.rotation;
    gsap.set(belt, { rotation: currentRotation });
    positionItems();
    updateActiveItem();
  }

  // Hover stops rotation
  conveyorWrap.addEventListener("mouseenter", () => {
    pauseAutoRotate();
    clearTimeout(idleTimer);
  });

  conveyorWrap.addEventListener("mouseleave", () => {
    resetIdleTimer();
  });

  startAutoRotate();
  window.addEventListener("resize", positionItems);
}

document.addEventListener("DOMContentLoaded", init);
