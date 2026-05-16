<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Registration Form</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <div class="container">
    <h1>Codes With Sidra</h1>

    <form action="save.php" method="post" enctype="multipart/form-data">
      <fieldset>
        <legend>Student Registration Form</legend>

        <div class="form-group">
          <label>Full Name:</label>
          <input type="text" placeholder="Enter your name" name="name" required autofocus />
        </div>

        <div class="form-group">
          <label>Email:</label>
          <input type="email" placeholder="email" name="email" required />
        </div>

        <div class="form-group">
          <label>Password:</label>
          <input type="password" placeholder="Password" minlength="8" maxlength="16" name="password" required />
        </div>

        <div class="form-group">
          <label>Age:</label>
          <input type="number" min="4" max="25" name="age" required />
        </div>

        <div class="form-group">
          <label>Gender:</label>
          <div class="options">
            <label><input type="radio" value="male" checked name="gender" /> Male</label>
            <label><input type="radio" value="female" name="gender" /> Female</label>
          </div>
        </div>

        <div class="form-group">
          <label>Select Class:</label>
          <select name="class">
            <option value="">Select class</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div class="form-group">
          <label>Hobbies:</label>
          <div class="options">
            <label><input type="checkbox" name="hobbies[]" value="reading" checked /> Reading</label>
            <label><input type="checkbox" name="hobbies[]" value="sports" /> Sports</label>
            <label><input type="checkbox" name="hobbies[]" value="coding" /> Coding</label>
          </div>
        </div>

        <div class="form-group">
          <label>Date of Birth:</label>
          <input type="date" name="dob" required />
        </div>

        <div class="form-group">
          <label>Favourite Color:</label>
          <input type="color" name="favorite_color">
        </div>

        <div class="form-group">
          <label>Upload Image:</label>
          <input type="file" name="profile_picture">
        </div>

        <div class="form-group">
          <label>Message:</label>
          <textarea rows="4" name="msg"></textarea>
        </div>

        <input type="submit" value="Register Now">

      </fieldset>
    </form>
  </div>

</body>

</html>