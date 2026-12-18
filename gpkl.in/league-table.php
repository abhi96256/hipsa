<?php include("common/head.php") ?>
<?php include("common/header.php") ?>

<style>

/* body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: white;
} */

.points-section {
  text-align: center;
}

.points-title {
  font-size: 2.5rem;
  font-weight: bold;
  color: white;
  background-color: black;
  padding: 30px 0;
  margin-bottom: 20px;
}

.points-table thead {
    text-align: center;
}

.toggle-group {
  margin: 20px auto;
}

.toggle-btn {
  padding: 10px 25px;
  border: none;
  font-weight: bold;
  font-size: 1rem;
  background-color: #1c1464;
  color: white;
  margin: 0 5px;
  border-radius: 6px;
  cursor: pointer;
}

.toggle-btn.active {
  background-color: #b51010;
  color: white;
}

.points-table-wrapper {
  overflow-x: auto;
  margin-top: 20px;
}

.points-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 1rem;
}

.points-table thead th {
  background-color: black;
  color: white;
  padding: 10px;
}

.points-table tbody td {
  padding: 12px 8px;
  text-align: center;
  border-bottom: 1px solid #ccc;
}

.points-table tbody tr.alt {
  background-color: #f0f0f0;
}

.points-table td img {
  width: 30px;
  height: auto;
  vertical-align: middle;
  margin-right: 8px;
}


</style>
        <div class="bigslam-page-title-wrap bigslam-style-medium bigslam-left-align"
           style="background-color: black;">
          <div class="bigslam-header-transparent-substitute"></div>
          <div class="bigslam-page-title-overlay"></div>
          <div class="bigslam-page-title-container bigslam-container">
            <div class="bigslam-page-title-content bigslam-item-pdlr">
              <!-- <h1 class="bigslam-page-title" style="text-align: center;">Points Table</h1> -->
            </div>
          </div>
        </div>





        <section class="points-section">
    <h1 class="points-title" style="text-align: center; color: white;">POINTS TABLE</h1>

    <div class="toggle-group" id="pointsToggle">
      <button class="toggle-btn active" data-target="mensTable">Mens</button>
      <button class="toggle-btn" data-target="womensTable">Womens</button>
    </div>

    <!-- Mens Table -->
    <div id="mensTable" class="points-table-wrapper">
      <table class="points-table">
        <thead>
          <tr>
            <th>POS</th>
            <th>TEAMS</th>
            <th>P</th>
            <th>W</th>
            <th>L</th>
            <th>T</th>
            <th>+/-</th>
            <th>PTS</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td><img src="https://gi-pkl.com/upload/team/Marathi.png" alt=""> Marathi Vultures</td>
            <td>5</td><td>3</td><td>2</td><td>0</td><td>39</td><td>14</td>
          </tr>
          <tr class="alt">
            <td>2</td>
            <td><img src="https://gi-pkl.com/upload/team/Tamil-Lioness.png" alt=""> Tamil Lions</td>
            <td>5</td><td>3</td><td>2</td><td>0</td><td>28</td><td>14</td>
          </tr>
          <tr>
            <td>3</td>
            <td><img src="https://gi-pkl.com/upload/team/Bhojpuri.png" alt=""> Bhojpuri Leopards</td>
            <td>5</td><td>3</td><td>2</td><td>0</td><td>-1</td><td>13</td>
          </tr>
          <tr class="alt">
            <td>4</td>
            <td><img src="https://gi-pkl.com/upload/team/Punjabi-Tigress.png" alt=""> Punjabi Tigers</td>
            <td>5</td><td>3</td><td>2</td><td>0</td><td>5</td><td>12</td>
          </tr>
          <tr>
            <td>5</td>
            <td><img src="https://gi-pkl.com/upload/team/Telugu-Cheetahs.png" alt=""> Telugu Panthers</td>
            <td>5</td><td>2</td><td>3</td><td>0</td><td>-1</td><td>10</td>
          </tr>
          <tr class="alt">
            <td>6</td>
            <td><img src="https://gi-pkl.com/upload/team/Haryanvi.png" alt=""> Haryanvi Sharks</td>
            <td>5</td><td>1</td><td>4</td><td>0</td><td>-70</td><td>4</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Womens Table -->
    <div id="womensTable" class="points-table-wrapper" style="display: none;">
      <table class="points-table">
        <thead>
          <tr>
            <th>POS</th>
            <th>TEAMS</th>
            <th>P</th>
            <th>W</th>
            <th>L</th>
            <th>T</th>
            <th>+/-</th>
            <th>PTS</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td><img src="https://gi-pkl.com/upload/team/Tamil-Lioness.png" alt=""> Tamil Lioness</td>
            <td>5</td><td>4</td><td>1</td><td>0</td><td>39</td><td>16</td>
          </tr>
          <tr class="alt">
            <td>2</td>
            <td><img src="https://gi-pkl.com/upload/team/Punjabi-Tigress.png" alt=""> Punjabi Tigress</td>
            <td>5</td><td>3</td><td>1</td><td>1</td><td>63</td><td>15</td>
          </tr>
          <tr>
            <td>3</td>
            <td><img src="https://gi-pkl.com/upload/team/Telugu-Cheetahs.png" alt=""> Telugu Cheetahs</td>
            <td>5</td><td>2</td><td>2</td><td>1</td><td>41</td><td>12</td>
          </tr>
          <tr class="alt">
            <td>4</td>
            <td><img src="https://gi-pkl.com/upload/team/Bhojpuri.png" alt=""> Bhojpuri Leopardess</td>
            <td>5</td><td>2</td><td>3</td><td>0</td><td>-23</td><td>9</td>
          </tr>
          <tr>
            <td>5</td>
            <td><img src="https://gi-pkl.com/upload/team/Marathi.png" alt=""> Marathi Falcons</td>
            <td>5</td><td>2</td><td>3</td><td>0</td><td>-29</td><td>9</td>
          </tr>
          <tr class="alt">
            <td>6</td>
            <td><img src="https://gi-pkl.com/upload/team/Haryanvi.png" alt=""> Haryanvi Eagles</td>
            <td>5</td><td>1</td><td>4</td><td>0</td><td>-91</td><td>4</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <script>
    const toggleBtns = document.querySelectorAll('.toggle-btn');
    const tables = {
      mensTable: document.getElementById('mensTable'),
      womensTable: document.getElementById('womensTable'),
    };

    toggleBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // toggle buttons
        toggleBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // show/hide tables
        const target = btn.dataset.target;
        Object.keys(tables).forEach(id => {
          tables[id].style.display = id === target ? 'block' : 'none';
        });
      });
    });
  </script>





 <?php include("common/footer.php"); ?>