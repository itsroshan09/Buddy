<?php

include_once(dirname(__DIR__) . '/templates/tpl_common.php');
draw_header("Adoption List", array('adopt-list.css'), array('search.js'));


include_once(dirname(__DIR__) . '/database/db_pet.php');

$pets = getAllPets();

?>
<style>
  

#search-container {
  background-color: #fff;
  border: 1px solid #ddd;
  margin: 20px auto;
  padding: 20px;
  width: 80%;
}

form {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}

.group {
  margin-bottom: 15px;
}

label {
  font-weight: bold;
}

input[type="text"] {
  padding: 8px;
  width: 200px;
  box-sizing: border-box;
}



input[type="submit"] {
 border-radius:160px;
  padding: 8px 15px;
  height:50px;
  cursor: pointer;
  border: none;
  background-color:Green;
  font-size:25px;
}



.adopt-list-item img {
  max-width: 100%;
  height: auto;
  border: 1px solid #ddd;
}

.adopt-list-item h3 {
  margin: 10px 0;
  font-size: 1.2em;
}
body {
  font-family: 'Arial', sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f0f0f0;
}

#search-container {
  background-color: #fff;
  border: 1px solid #ddd;
  margin: 20px auto;
  padding: 20px;
  width: 80%;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

form {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}

.group {
  margin-bottom: 15px;
}

label {
  font-weight: bold;
}

input[type="text"] {
  padding: 10px;
  width: 200px;
  box-sizing: border-box;
  border: 1px solid #ddd;
  border-radius: 5px;
}

input[type="submit"] {
  border-radius: 5px;
  padding: 10px 15px;
  cursor: pointer;
  border: none;
  background-color: #4caf50;
  color: #fff;
  font-size: 16px;
  transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
  background-color: #45a049;
}

.

.adopt-list-item {
  background-color: #fff;
  border: 1px solid #ddd;
  margin: 10px;
  padding: 10px;
  width: 200px;
  box-sizing: border-box;
  text-align: center;
  border-radius: 5px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}





</style>
<section id='search-container'>
  <form>
    <input hidden name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <div class="group">
      <label for="name">Name:</label> <br/>
      <input type="text" id="name" name="name" list="suggestions-name">
      <datalist id="suggestions-name"></datalist>
    </div>
    <div class="group">
      <label for="species">Species:</label> <br/>
      <input type="text" id="species" name="species" list="suggestions-species">
      <datalist id="suggestions-species"></datalist>
    </div>
    <div class="group">
      <label for="color">Color:</label> <br/>
      <input type="text" id="color" name="color" list="suggestions-color">
      <datalist id="suggestions-color"></datalist>
    </div>
    <div class="group">
      <label for="age">Age:</label> <br/>
      <input type="text" id="age" name="age" list="suggestions-age">
      <datalist id="suggestions-age"></datalist>
    </div>
    <div class="group">
      <label for="location">Location:</label> <br/>
      <input type="text" id="location" name="location" list="suggestions-location">
      <datalist id="suggestions-location"></datalist>
    </div>

    <input type="submit" value="Search">
  </form>
</section>

<section class="adopt-list" id="adopt-list">
  <?php
  foreach ($pets as $pet) { ?>
    <article class="adopt-list-item">
      <img src="<?= htmlentities($pet['photo']) ?>" />
      <h3><?= $pet['name'] ?>, <?= htmlentities($pet['age']) ?></h3>
      <a href="/buddy/pages/pet.php?pet_id=<?= htmlentities($pet['id']) ?>"><button>View Post</button></a>
    </article>
  <?php } ?>
</section>


<?php
draw_footer();
?>