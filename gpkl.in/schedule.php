<?php include("common/head.php") ?>
<?php include("common/header.php") ?>

<style>


/* body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: #231f63;
  color: white;
  text-align: center;
  background-color: #242168;
} */


.bigslam-body-wrapper.clearfix.bigslam-with-transparent-header.bigslam-with-frame {
    background-color: #242168;
}


.container {
  padding: 20px;
  max-width: 1200px;
  margin: auto;
  text-align:center;
}

.headline {
  font-size: 1.5rem;
  margin-bottom: 30px;
}

.gender-toggle {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
  gap: 10px;
}

.gender-toggle .tab {
  background-color: #b51010;
  color: white;
  padding: 10px 30px;
  border: none;
  font-size: 1rem;
  cursor: pointer;
  border-radius: 5px;
}

.gender-toggle .tab.active {
  background-color: #b51010;
}

.match-tabs {
  display: flex;
  justify-content: center;
  background-color: #1c1464;
  border-radius: 6px;
  overflow: hidden;
  margin-bottom: 30px;
}

.match-tab {
  flex: 1;
  padding: 12px;
  font-weight: bold;
  color: white;
  background-color: transparent;
  border: none;
  cursor: pointer;
}

.match-tab.active {
  background-color: #b51010;
}

.no-match {
  background-color: #241f5a;
  padding: 40px 10px;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(0,0,0,0.3);
}

.no-match p {
  color: #e41515;
  font-size: 1.3rem;
  font-weight: bold;
  margin: 0;
}




@media (max-width: 600px) {
  .gender-toggle {
    flex-direction: column;
  }

  .match-tabs {
    flex-direction: column;
  }

  .match-tab {
    border-bottom: 1px solid #312d79;
  }

  .match-tab:last-child {
    border-bottom: none;
  }

  .headline {
    font-size: 1.2rem;
  }

}




</style>
      <div class="bigslam-page-title-wrap bigslam-style-medium bigslam-center-align">
        <div class="bigslam-page-title-wrap bigslam-style-medium bigslam-center-align" style="background-color: black;">
          <div class="bigslam-page-title-overlay"></div>
          <div class="bigslam-page-title-container bigslam-container">
            <div class="bigslam-page-title-content bigslam-item-pdlr">
              <h4 class="bigslam-page-title"></h4>
            </div>
          </div>
        </div>
      </div>






      <div class="container">
    <h5 class="headline" style="color:white;">🏆 The Tamil Lioness have emerged as the ultimate champions of GPKL 2025 🏆</h5>

    <div class="gender-toggle" id="genderTabs">
      <button class="tab active">Mens</button>
      <button class="tab">Womens</button>
    </div>

    <div class="match-tabs" id="matchTabs">
      <button class="match-tab active">Upcoming</button>
      <button class="match-tab">Live</button>
      <button class="match-tab">Recent</button>
    </div>

    <div class="no-match">
      <p>NO MATCH FOUND</p>
    </div>
  </div>
 


  <script>
  // Function to toggle active class
  function toggleActive(containerId, buttonClass) {
    const container = document.getElementById(containerId);
    const buttons = container.getElementsByClassName(buttonClass);

    for (let btn of buttons) {
      btn.addEventListener("click", () => {
        for (let otherBtn of buttons) {
          otherBtn.classList.remove("active");
        }
        btn.classList.add("active");
      });
    }
  }

  // Apply toggle for both tab groups
  toggleActive("genderTabs", "tab");
  toggleActive("matchTabs", "match-tab");
</script>

  

  
 



  <?php include("common/footer.php"); ?>