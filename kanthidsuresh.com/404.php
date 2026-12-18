<?php
  if($_SERVER['REQUEST_URI'] == "https://www.kanthidsuresh.com/bio/" or "https://www.kanthidsuresh.com/bio/#:~:text=Kanthi%20D%20Suresh%20is%20editor,first%20live%20digital%20sports%20channel.") {
    header("Location: https://www.kanthidsuresh.com/bio"); // home page URL
    exit();
  }
?>