Shery.mouseFollower();
Shery.makeMagnet(".magnet");
Shery.hoverWithMediaCircle(".hvr", {
  videos: ["./0.mp4", "./2.mp4", "./3.mp4"],
});

function intit(){
  gsap.registerPlugin(ScrollTrigger);
const locoScroll = new LocomotiveScroll({
  el: document.querySelector("#main"),
  smooth: true
});

locoScroll.on("scroll", ScrollTrigger.update);

ScrollTrigger.scrollerProxy("#main", {
  scrollTop(value) {
    return arguments.length ? locoScroll.scrollTo(value, 0, 0) : locoScroll.scroll.instance.scroll.y;
  },
  getBoundingClientRect() {
    return {top: 0, left: 0, width: window.innerWidth, height: window.innerHeight};
  },
  pinType: document.querySelector("#main").style.transform ? "transform" : "fixed"
});
 
ScrollTrigger.addEventListener("refresh", () => locoScroll.update());

ScrollTrigger.refresh();

}
intit();
var tl= gsap.timeline();
tl.from("#home #nav a, #home #right a, #home #right i",{
  y:-100,
  duration:1,
  delay:0.5,
  opacity:0,
  stagger:0.4
})
tl.from("#herotext",{
  y:-200,
  duration:1,
  delay:0.5,
  opacity:0,
  stagger:0.5
})
gsap.to("#herotext h1",{
  transform:"translateX(-55%)",
  fontWeight:"100",
  scrollTrigger:{
    trigger:"#trigger",
    scroller:"#main",
    start:"top 0",
    end:"top -150%",
    scrub:1.5,
    pin:true, 
  }  
})
gsap.from("#homemain h1, #slogan p",{
  y:100,
  opacity:0,
  stagger:1,
  scrollTrigger:{
    trigger:"#homemain h1, #slogan p",
    scroller:"#main",
    start: "center 80%", 
    end: "center 90%",
    endTrigger:".end",
    scrub:3,
  }
})
gsap.from("#heading h1",{
  x:-100,
  opacity:0,
  duration:5,
  delay:2,
  stagger:2,
  scrollTrigger:{
    trigger:"#heading h1",
    scroller:"#main",
    start: "center 80%", 
    end: "center 100%",
    endTrigger:".end",
    scrub:3,
  }
})
gsap.from("#herotext2",{
  y:-200,
  duration:1,
  delay:0.5,
  opacity:0,
  stagger:0.5
})
gsap.to("#herotext2 h1",{
  transform:"translateX(-250%)",
  fontWeight:"100",
  scrollTrigger:{
    trigger:"#trigger2",
    scroller:"#main",
    start:"top 0",
    end:"top -200%",
    scrub:1,
    stagger:0.5,
    pin:true, 
  },
})
gsap.to("#about",{
    y:400,
    stagger:0.3,
    scrollTrigger:{
      trigger:"#about",
      scroller:"#aboutsec",
      start:"center 10%",
      end:"center 60%",
      scrub:3,
      stagger:0.5,
      pin:true,
      
    }
  })
gsap.from("#about h1",{
    x:800,
    stagger:0.2,
    scrollTrigger:{
      trigger:"#about h1",
      scroller:"#aboutsec",
      start: "center 60%", 
      end: "center 10%",
      endTrigger:".end",
      scrub:2,
      stagger:0.5,
    },
  })

document.addEventListener("DOMContentLoaded", function() {
  const menuButton = document.querySelector(".ri-menu-line");
  const rightDiv = document.getElementById("right");
  if (menuButton && rightDiv) {
    menuButton.addEventListener("click", function() {
      if (rightDiv.style.display === "block") {
        rightDiv.style.display = "none";
      } else {
        rightDiv.style.display = "block";
      }
    });
  }
});
