<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyWebsite</title>
</head>
<body>
    <main>
        <form action="includes/formhandler.php" method="post">
            <label for="primeironome">Firstname?</label>
            <input type="text" id="primeironome" name="primeironome" placeholder="Firstname">

            <label for="lastname">Lastname?</label>
            <input type="text" id="lastname" name="lastname" placeholder="Lastname">

            <label for="pet">Pet?</label>
            <select name="pet" id="pet">
                <option value="none">None</option>
                <option value="dog">Dog</option>
                <option value="cat">Cat</option>
            </select>

            <button type="submit">Submit</button>
        </form>
    </main>
</body>
</html>