<?php include("common/head.php") ?>
<?php include("common/header.php") ?>


  <div class="bigslam-page-title-wrap bigslam-style-medium bigslam-center-align">
  <div
  class="bigslam-page-title-wrap bigslam-style-medium bigslam-center-align"
  style="background-color: black;">
  <div class="bigslam-page-title-overlay"></div>
  <div class="bigslam-page-title-container bigslam-container">
    <div class="bigslam-page-title-content bigslam-item-pdlr">
      <h4 class="bigslam-page-title"></h4>
    </div>
  </div>
</div>




<style>

    .container {
        max-width: 1200px;
        margin: auto;
        padding: 20px;
        color: white;
    }
    .title {
        text-align: center;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }
    .controls {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    select, button {
        font-family: inherit;
        border-radius: 20px;
        padding: 6px 12px;
        border: none;
        font-size: 1rem;
    }
    select {
        background: white;
        color: black;
    }
    .toggle-btns {
        display: inline-flex;
        border-radius: 30px;
        background: white;
        overflow: hidden;
    }
    .toggle-btns button {
        padding: 8px 16px;
        cursor: pointer;
        border: none;
        background: none;
        color: black;
        font-weight: bold;
    }
    .toggle-btns button.active {
        background: #E3000F;
        color: white;
    }
    .cards {
        display: grid;
        gap: 15px;
        grid-template-columns: repeat(auto-fit, minmax(32%, 1fr));
    }
    .card {
        background: white;
        color: black;
        border-radius: 10px;
        border: 2px solid #E3000F;
        overflow: hidden;
        width:375px;
        padding: 10px;
    }
    .card-header {
        background: #1E1A78;
        color: white;
        text-align: center;
        padding: 6px;
        font-weight: bold;
        border-radius: 25px;
        margin: 20px;
    }
    .card-content {
        text-align: center;
        padding: 10px;
    }
    .card-number {
    font-size: 3.5rem;
    font-weight: bold;
    color: #E3000F;
    padding: 0 2rem;
    }
    /* .card img {
        max-height: 50px;
        margin: 10px 0;
    } */
    .card-list {
        padding: 0;
        margin: 0;
        list-style: none;
    }
    .card-list li {
        padding: 4px 8px;
        border-top: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
        margin-bottom:0px;
    }
    .card-list small {
        color: #666;
        display: block;
    }

    .logoNumber {
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .logoNumber img {
        width: 150px;
        max-height: max-content;
        border-left: 1px solid #000;
    }

    .teamName {
    font-size: 1.2rem;
    font-weight: 800 !important;
    text-align: center !important;
    margin: 10px 0px 15px;
}

.playerName {
    font-size: 16px;
    font-weight: 600;
    color: #606060;
        text-align: justify;
}

/* 📱 Mobile Adjustments */
@media (max-width: 768px) {
    .card-number {
        font-size: 2.5rem;
        padding: 0 1rem;
    }

    .card-header {
        margin: 10px;
        font-size: 1rem;
    }

    .logoNumber {
        flex-direction: column;
    }

    .logoNumber img {
        border-left: none;
        border-top: 1px solid #000;
        margin-top: 5px;
    }

    .cards {
    gap: 10px 160px;
}
.card {
    width: 100%;
}
}

@media (max-width: 480px) {
    .card-number {
        font-size: 2rem;
    }
    
    .teamName {
        font-size: 1rem;
    }
    
    .playerName {
        font-size: 14px;
    }
}
</style>

<div class="container">
    <div class="title">🏆 The Tamil Lioness have emerged as the ultimate champions of GIPKL 2025 🏆</div>
    <div class="controls">
        <div>
            Tournament: 
            <select id="tournamentSelect">
                <option value="mens">GIPKL 2025 - Mens</option>
                <option value="womens">GIPKL 2025 - Womens</option>
            </select>
        </div>
        <div class="toggle-btns">
            <button id="playerBtn" class="active">Player</button>
            <button id="teamBtn">Team</button>
        </div>
    </div>
    <div id="cardsContainer" class="cards"></div>
</div>

<script>
const data = {
    mens: {
        players: [
            { 
              title: "Most Raid Points", 
              name: "Vishal Kharb", 
              logo: "/assets/upload/team/marathi-vultures.png", 
              number: 61, 
              list: [
                { name: "Sachin Bidhan", team: "Tamil Lions", value: 58 },
                { name: "Anas Khan", team: "Bhojpuri Leopards", value: 57 },
                { name: "Sourabh Dahiya", team: "Telugu Panthers", value: 42 },
                { name: "Hitesh Dahiya", team: "Punjabi Tigers", value: 42 },
                { name: "Sunil Narwal", team: "Marathi Vultures", value: 40 },
                { name: "Ashu Narwal", team: "Marathi Vultures", value: 39 },
                { name: "Aditya Hooda", team: "Tamil Lions", value: 37 },
                { name: "Ajay Chahal", team: "Tamil Lions", value: 21 },
                { name: "Nitesh Narwal", team: "Telugu Panthers", value: 21 }
                
              ]
            },
            {
              title: "Most Super 10's", 
              name: "Sourabh Dahiya", 
              logo: "/assets/upload/team/telgu-panthers.png", 
              number: 3, 
              list: [
                { name: "Tanu Taliyal", team: "Bhojpuri Leopards", value: 3 },
                { name: "Sachin Bidhan", team: "Tamil Lions", value: 3 },
                { name: "Vishal Kharb", team: "Marathi Vultures", value: 3 },
                { name: "Ashu Narwal", team: "Marathi Vultures", value: 2 },    
                { name: "Aditya Hooda", team: "Tamil Lions", value: 2 },
                { name: "Hitesh Dahiya", team: "Punjabi Tigers", value: 2 },
                { name: "Sunil Narwal", team: "Marathi Vultures", value: 2 },
                { name: "Ankit Hooda", team: "Haryanvi Sharks", value: 1 },
                { name: "Vicky", team: "Haryanvi Sharks", value: 1 },
                
              ]
            },
            { 
              title: "Most Super Raids", 
              name: "Sourabh Dahiya", 
              logo: "/assets/upload/team/telgu-panthers.png", 
              number: 2, 
              list: [
                { name: "Sachin Bidhan", team: "Tamil Lions", value: 2 },
                { name: "Ritesh", team: "Haryanvi Sharks", value: 1 },
                { name: "Sachin", team: "Haryanvi Sharks", value: 1 },
                { name: "Sawin Narwal", team: "Telugu Panthers", value: 1 },
                { name: "Marcell Barnabas", team: "Tamil Lions", value: 1 },
                { name: "Nitesh Narwal", team: "Telugu Panthers", value: 1 },
                { name: "Hitesh Dahiya", team: "Punjabi Tigers", value: 1 },
                { name: "Shiv Kumar", team: "Bhojpuri Leopards", value: 1 },
                  { name: "Sunil Narwal", team: "Marathi Vultures", value: 1 }
              ] 
            },
            { 
              title: "Most Tackle Points", 
              name: "Sahil Balyan", 
              logo: "/assets/upload/team/marathi-vultures.png", 
              number: 42, 
              list: [
                { name: "Parveen", team: "Tamil Lions", value: 37 },
                { name: "Ajay Mor", team: "Punjabi Tigers", value: 33 },
                { name: "Sachin", team: "Bhojpuri Leopards", value: 28 },
                { name: "Yash Hooda", team: "Tamil Lions", value: 22 },
                { name: "Rahul Rathee", team: "Marathi Vultures", value: 21 },
                { name: "Rajesh Hooda", team: "Haryanvi Sharks", value: 21 },
                { name: "Mayank Narwal", team: "Telugu Panthers", value: 19 },
                { name: "Kapil Narwal", team: "Marathi Vultures", value: 17 },
                { name: "Rohit", team: "Bhojpuri Leopards", value: 15 },
                
              ]
            },
            {
              title: "Most High 5's", 
              name: "Ajay Mor", 
              logo: "/assets/upload/team/punjabi-tigers.png", 
              number: 5, 
              list: [
                { name: "Sachin", team: "Bhojpuri Leopards", value: 4 },
                { name: "Sahil Balyan", team: "Marathi Vultures", value: 4 },
                { name: "Rajesh Hooda", team: "Haryanvi Sharks", value: 3 },
                { name: "Parveen", team: "Tamil Lions", value: 3 },    
                { name: "Rahul Rathee", team: "Marathi Vultures", value: 2 },
                { name: "Mayank Narwal", team: "Telugu Panthers", value: 2 },
                { name: "Yash Hooda", team: "Tamil Lions", value: 2 },
                { name: "Sahil", team: "Haryanvi Sharks", value: 1 },
                { name: "Pardeep Thakur", team: "Telugu Panthers", value: 1 },
                
              ]
            },
            { 
              title: "Most Super Tackles", 
              name: "Sahil Balyan", 
              logo: "/assets/upload/team/marathi-vultures.png", 
              number: 6, 
              list: [
                { name: "Lakhwinder Singh", team: "Punjabi Tigers", value: 3 },
                { name: "Parveen", team: "Tamil Lions", value: 3 },
                { name: "Vishal Kharb", team: "Marathi Vultures", value: 3 },
                { name: "Nikhil Cm", team: "Punjabi Tigers", value: 2 },
                { name: "Ashu Narwal", team: "Marathi Vultures", value: 2 },
                { name: "Afjal Khan", team: "Haryanvi Sharks", value: 2 },
                { name: "Rajesh Hooda", team: "Haryanvi Sharks", value: 2 },
                { name: "Sonu Kushwah", team: "Haryanvi Sharks", value: 2 },
                  { name: "Mayank Narwal", team: "Telugu Panthers", value: 2 }
              ] 
            }
        ],
        teams: [
            { 
              title: "Raid Points",
               name: "Marathi Vultures", 
               logo: "/assets/upload/team/marathi-vultures.png", 
               number: 163, 
               list: [
                { name: "Tamil Lions", value: 158 },
                { name: "Punjabi Tigers", value: 128 },
                { name: "Telugu Panthers", value: 122 },
                { name: "Haryanvi Sharks", value: 105 },
                { name: "Bhojpuri Leopards", value: 105 }
             
               ] 
            },
            { 
              title: "Tackle Points",
               name: "Marathi Vultures", 
               logo: "/assets/upload/team/marathi-vultures.png", 
               number: 115, 
               list: [
                { name: "Tamil Lions", value: 94 },
                { name: "Punjabi Tigers", value: 88 },
                { name: "Bhojpuri Leopards", value: 74 },
                { name: "Haryanvi Sharks", value: 72 },
                { name: "Telugu Panthers", value: 70 }
                
               ] 
            },
            { 
              title: "Super 10's",
               name: "Marathi Vultures", 
               logo: "/assets/upload/team/marathi-vultures.png", 
               number: 7, 
               list: [
                { name: "Tamil Lions", value: 5 },
                { name: "Punjabi Tigers", value: 4 },
                { name: "Telugu Panthers", value: 3 },
                { name: "Haryanvi Sharks", value: 3 },
                { name: "Bhojpuri Leopards", value: 3 }
                
               ] 
            },
            { 
              title: "High 5's",
               name: "Telugu Panthers", 
               logo: "/assets/upload/team/telgu-panthers.png", 
               number: 6, 
               list: [
                { name: "Punjabi Tigers", value: 6 },
                { name: "Marathi Vultures", value: 6 },
                { name: "Tamil Lions", value: 6 },
                { name: "Haryanvi Sharks", value: 5 },
                { name: "Bhojpuri Leopards", value: 5 }
             
               ] 
            },
            { 
              title: "Super Raids",
               name: "Telugu Panthers", 
               logo: "/assets/upload/team/telgu-panthers.png", 
               number: 4, 
               list: [
                { name: "Tamil Lions", value: 3 },
                { name: "Haryanvi Sharks", value: 2 },
                { name: "Marathi Vultures", value: 2 },
                { name: "Punjabi Tigers", value: 1 },
                { name: "Bhojpuri Leopards", value: 1 }
               
               ] 
            },
            { 
              title: "Super Tackles",
               name: "Marathi Vultures", 
               logo: "/assets/upload/team/marathi-vultures.png", 
               number: 13, 
               list: [
                { name: "Haryanvi Sharks", value: 8 },
                { name: "Punjabi Tigers", value: 8 },
                { name: "Telugu Panthers", value: 7 },
                { name: "Tamil Lions", value: 7 },
                { name: "Bhojpuri Leopards", value: 5 }
           
               ] 
            },
             { 
              title: "All Out Inflicted",
               name: "Marathi Vultures", 
               logo: "/assets/upload/team/marathi-vultures.png", 
               number: 14, 
               list: [
                { name: "Punjabi Tigers", value: 11 },
                { name: "Tamil Lions", value: 10 },
                { name: "Telugu Panthers", value: 9 },
                { name: "Bhojpuri Leopards", value: 7 },
                { name: "Haryanvi Sharks", value: 4 },
           
               ] 
            },
             { 
              title: "Total Points",
               name: "Marathi Vultures", 
               logo: "/assets/upload/team/marathi-vultures.png", 
               number: 308, 
               list: [
                { name: "Tamil Lions", value: 277 },
                { name: "Punjabi Tigers", value: 249 },
                { name: "Telugu Panthers", value: 206 },
                { name: "Tamil Lions", value: 199 },
                { name: "Bhojpuri Leopards", value: 191 }
           
               ] 
            }
           
            
          
        ]
    },
    womens: {
        players: [
                {
              title: "Most Raid Points", 
              name: "Rachna Vilas", 
              logo: "/assets/upload/team/tamil-lions.png", 
              number: 68, 
              list: [
                { name: "Kirti", team: "Punjabi Tigress", value: 58 },
                { name: "Tanu Taliyal", team: "Bhojpuri Leopards", value: 55 },
                { name: "Sarika Yadav", team: "Telugu Cheetahs", value: 55 },
                { name: "Navneet", team: "Tamil Lioness", value: 53 },    
                { name: "Sarita Sangwan", team: "Marathi Falcons", value: 49 },
                { name: "Meera", team: "Punjabi Tigress", value: 40 },
                { name: "Sindhuja", team: "Bhojpuri Leopards", value: 35 },
                { name: "Parveen Sharma", team: "Marathi Falcons", value: 32 },
                { name: "Monika", team: "Telugu Cheetahs", value: 32 },
         
              ]
            },
                {
              title: "Most Super 10's", 
              name: "Kirti", 
              logo: "/assets/upload/team/punjabi-tigerss.png", 
              number: 4, 
              list: [
                { name: "Sarika Yadav", team: "Telugu Cheetahs", value: 3 },
                { name: "Navneet", team: "Tamil Lioness", value: 3 },
                { name: "Sarita Sangwan", team: "Marathi Falcons", value: 2 },
                { name: "Meera", team: "Punjabi Tigress", value: 2 },    
                { name: "Tanu Taliyal", team: "Bhojpuri Leopards", value: 2 },
                { name: "Rachna Vilas", team: "Tamil Lioness", value: 2 },
                { name: "Parveen Sharma", team: "Marathi Falcons", value: 1 },
                { name: "Rachana", team: "Telugu Cheetahs", value: 0 },
                { name: "Kamaljit Kaur", team: "Tamil Lioness", value: 0 },
            
              ]
            },
                {
              title: "Most Super Raids", 
              name: "Tanu Taliyal", 
              logo: "/assets/upload/team/bujpuri-leopardess.png", 
              number: 3, 
              list: [
                { name: "Rachna Vilas", team: "Tamil Lioness", value: 3 },
                { name: "Sarita Sangwan", team: "Marathi Falcons", value: 2 },
                { name: "Meera", team: "Punjabi Tigress", value: 2 },
                { name: "Sarika Yadav", team: "Telugu Cheetahs", value: 2 },    
                { name: "Ms. Hildah Wambani", team: "Telugu Cheetahs", value: 1 },
                { name: "Urmila", team: "Haryanvi Eagles", value: 1 },
                { name: "Ritu", team: "Telugu Cheetahs", value: 1 },
                { name: "Navneet", team: "Tamil Lioness", value: 1 },
                { name: "Rachana", team: "Telugu Cheetahs", value: 0 },
             
              ]
            },
                {
              title: "Most Tackle Points", 
              name: "Nikita", 
              logo: "/assets/upload/team/telugu-cheetas.png", 
              number: 31, 
              list: [
                { name: "Madina", team: "Marathi Falcons", value: 19 },
                { name: "Tanu", team: "Tamil Lioness", value: 18 },
                { name: "Rebhi", team: "Tamil Lioness", value: 17 },
                { name: "Barkha", team: "Punjabi Tigress", value: 16 },    
                { name: "Priyanka", team: "Tamil Lioness", value: 16 },
                { name: "Janifer", team: "Punjabi Tigress", value: 13 },
                { name: "Meera", team: "Punjabi Tigress", value: 11 },
                { name: "Tannu", team: "Punjabi Tigress", value: 11 },
                { name: "Navneet", team: "Tamil Lioness", value: 11 },
              
              ]
            },
                {
              title: "Most High 5's", 
              name: "Nikita", 
              logo: "/assets/upload/team/telugu-cheetas.png", 
              number: 5, 
              list: [
                { name: "Madina", team: "Marathi Falcons", value: 3 },
                { name: "Priyanka", team: "Tamil Lioness", value: 2 },
                { name: "Anjali", team: "Haryanvi Eagles", value: 1 },
                { name: "Meena Kadyan", team: "Bhojpuri Leopards", value: 1 },    
                { name: "Amitha", team: "Haryanvi Eagles", value: 1 },
                { name: "Janifer", team: "Punjabi Tigress", value: 1 },
                { name: "Ritu", team: "Telugu Cheetahs", value: 1 },
                { name: "Tanu", team: "Tamil Lioness", value: 1 },
                { name: "Rachana", team: "Telugu Cheetahs", value: 0 },
         
              ]
            },
                {
              title: "Most Super Tackles", 
              name: "Nikita", 
              logo: "/assets/upload/team/telugu-cheetas.png", 
              number: 4, 
              list: [
                { name: "Amitha", team: "Haryanvi Eagles", value: 3 },
                { name: "Ritika", team: "Marathi Falcons", value: 3 },
                { name: "Urmila", team: "Haryanvi Eagles", value: 2 },
                { name: "Madina", team: "Marathi Falcons", value: 2 },    
                { name: "Priyanka", team: "Tamil Lioness", value: 2 },
                { name: "Suman Gurjar", team: "Tamil Lioness", value: 2 },
                { name: "Navneet", team: "Tamil Lioness", value: 2 },
                { name: "Tanu", team: "Tamil Lioness", value: 2 },
                { name: "Parveen Sharma", team: "Marathi Falcons", value: 1 },
      
              ]
            }
              
        ],
        teams: [
                 { 
              title: "Raid Points",
               name: "Tamil Lioness", 
               logo: "/assets/upload/team/tamil-lions.png", 
               number: 134, 
               list: [
                { name: "Telugu Cheetahs", value: 124 },
                { name: "Punjabi Tigress", value: 116 },
                { name: "Bhojpuri Leopardess", value: 103 },
                { name: "Marathi Falcons", value: 89 },
                { name: "Haryanvi Eagles", value: 65 },
             
               ] 
            },
                 { 
              title: "Tackle Points",
               name: "Tamil Lioness", 
               logo: "/assets/upload/team/tamil-lions.png", 
               number: 78, 
               list: [
                { name: "Telugu Cheetahs", value: 70 },
                { name: "Punjabi Tigress", value: 68 },
                { name: "Marathi Falcons", value: 48 },
                { name: "Bhojpuri Leopardess", value: 42 },
                { name: "Haryanvi Eagles", value: 36 },
              
               ] 
            },
                 { 
              title: "Super 10's",
               name: "Punjabi Tigress", 
               logo: "/assets/upload/team/punjabi-tigerss.png", 
               number: 6, 
               list: [
                { name: "Tamil Lioness", value: 5 },
                { name: "Marathi Falcons", value: 3 },
                { name: "Telugu Cheetahs", value: 3 },
                { name: "Bhojpuri Leopardess", value: 2 },
                { name: "Haryanvi Eagles", value: 0 },
            
               ] 
            },
                 { 
              title: "High 5's",
               name: "Telugu Cheetahs", 
               logo: "/assets/upload/team/telugu-cheetas.png", 
               number: 6, 
               list: [
                { name: "Marathi Falcons", value: 3 },
                { name: "Tamil Lioness", value: 3 },
                { name: "Haryanvi Eagles", value: 2 },
                { name: "Punjabi Tigress", value: 1 },
                { name: "Bhojpuri Leopardess", value: 1 },
              
               ] 
            },
                 { 
              title: "Super Raids",
               name: "Telugu Cheetahs", 
               logo: "/assets/upload/team/telugu-cheetas.png", 
               number: 4, 
               list: [
                { name: "Tamil Lioness", value: 4 },
                { name: "Bhojpuri Leopardess", value: 3 },
                { name: "Marathi Falcons", value: 2 },
                { name: "Punjabi Tigress", value: 2 },
                { name: "Haryanvi Eagles", value: 1 },
                
               ] 
            },
                 { 
              title: "Super Tackles",
               name: "Tamil Lioness", 
               logo: "/assets/upload/team/tamil-lions.png", 
               number: 9, 
               list: [
                { name: "Haryanvi Eagles", value: 8 },
                { name: "Marathi Falcons", value: 7 },
                { name: "Telugu Cheetahs", value: 6 },
                { name: "Punjabi Tigress", value: 2 },
                { name: "Bhojpuri Leopardess", value: 1 },
              
               ] 
            },
               { 
              title: "All Out Inflicted",
               name: "Punjabi Tigress", 
               logo: "/assets/upload/team/punjabi-tigerss.png", 
               number: 13, 
               list: [
                { name: "Tamil Lioness", value: 13 },
                { name: "Telugu Cheetahs", value: 11 },
                { name: "Bhojpuri Leopardess", value: 6 },
                { name: "Marathi Falcons", value: 4 },
                { name: "Haryanvi Eagles", value: 2 }
                
               ] 
            },
               { 
              title: "Total Points",
               name: "Tamil Lioness", 
               logo: "/assets/upload/team/tamil-lions.png", 
               number: 242, 
               list: [
                { name: "Telugu Cheetahs", value: 219 },
                { name: "Punjabi Tigress", value: 211 },
                { name: "Bhojpuri Leopardess", value: 160 },
                { name: "Marathi Falcons", value: 148 },
                { name: "Haryanvi Eagles", value: 109 }
                
               ] 
            },
        ]
    }
};

let currentView = "players";
let currentTournament = "mens";

function renderCards(){
    const container = document.getElementById("cardsContainer");
    container.innerHTML = "";
    data[currentTournament][currentView].forEach(item => {
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
            <div class="card-header">${item.title}</div>
            <div class="card-content">
                <div class="teamName">${item.name}</div>
                <div class="logoNumber"><div class="card-number">${item.number}</div><img src="${item.logo}" alt=""></div>
            </div>
            <ul class="card-list">
                ${item.list.map(li => `<li>
                    <div class="playerName">${li.name}<br><small>${li.team || ""}</small></div>
                    <div>${li.value}</div>
                </li>`).join("")}
            </ul>
        `;
        container.appendChild(card);
    });
}

document.getElementById("tournamentSelect").addEventListener("change", (e)=>{
    currentTournament = e.target.value;
    renderCards();
});
document.getElementById("playerBtn").addEventListener("click", ()=>{
    currentView = "players";
    document.getElementById("playerBtn").classList.add("active");
    document.getElementById("teamBtn").classList.remove("active");
    renderCards();
});
document.getElementById("teamBtn").addEventListener("click", ()=>{
    currentView = "teams";
    document.getElementById("teamBtn").classList.add("active");
    document.getElementById("playerBtn").classList.remove("active");
    renderCards();
});

// Initial load
renderCards();
</script>









  

 <?php include("common/footer.php"); ?>