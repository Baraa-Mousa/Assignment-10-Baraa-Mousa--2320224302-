<?php

// TODO 1: Create people array
$people = [
    [
        "name" => "Ahmad Ali",
        "role" => "Web Developer",
        "skills" => ["HTML", "CSS", "PHP"],
        "image" => "https://ui-avatars.com/api/?name=Ahmad+Ali&background=ce93d8&color=fff",
        "color" => "#ce93d8"
    ],
    [
        "name" => "Sara Hassan",
        "role" => "UI Designer",
        "skills" => ["Figma", "CSS", "Design"],
        "image" => "https://ui-avatars.com/api/?name=Sara+Hassan&background=f48fb1&color=fff",
        "color" => "#f48fb1"
    ],
    [
        "name" => "Omar Sami",
        "role" => "PHP Developer",
        "skills" => ["PHP", "MySQL", "HTML"],
        "image" => "https://ui-avatars.com/api/?name=Omar+Sami&background=81d4fa&color=fff",
        "color" => "#81d4fa"
    ],
    [
        "name" => "Lina Khaled",
        "role" => "Frontend Developer",
        "skills" => ["HTML", "CSS", "JavaScript"],
        "image" => "https://ui-avatars.com/api/?name=Lina+Khaled&background=a5d6a7&color=fff",
        "color" => "#a5d6a7"
    ],
    [
        "name" => "Mona Nasser",
        "role" => "Graphic Designer",
        "skills" => ["Photoshop", "Illustrator", "Branding"],
        "image" => "https://ui-avatars.com/api/?name=Mona+Nasser&background=ffcc80&color=fff",
        "color" => "#ffcc80"
    ],
    [
        "name" => "Kareem Youssef",
        "role" => "Backend Developer",
        "skills" => ["PHP", "Database", "API"],
        "image" => "https://ui-avatars.com/api/?name=Kareem+Youssef&background=b39ddb&color=fff",
        "color" => "#b39ddb"
    ]
];


// TODO 2: Create functions

function getTotalPeople($people) {
    return count($people);
}

function getCurrentDate() {
    return date("Y-m-d");
}

function searchPeople($people, $search) {
    $result = [];

    foreach ($people as $person) {
        if ($search == "" || stripos($person["name"], $search) !== false) {
            $result[] = $person;
        }
    }

    return $result;
}


// Get search value from URL
$search = $_GET["search"] ?? "";
$search = trim($search);

// Filter people
$filteredPeople = searchPeople($people, $search);

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #e0e0e0;
            line-height: 1.6;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #ce93d8;
        }

        .header .logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .header h1 {
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 5px;
        }

        .header h1 span {
            color: #ce93d8;
        }

        .header p {
            color: #aaa;
            font-size: 0.95rem;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-box {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 15px 30px;
            text-align: center;
        }

        .stat-box .number {
            font-size: 2rem;
            font-weight: 800;
            color: #ce93d8;
        }

        .stat-box .label {
            font-size: 0.85rem;
            color: #888;
        }

        .search-form {
            text-align: center;
            margin-bottom: 30px;
        }

        .search-form input[type="text"] {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #e0e0e0;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 1rem;
            width: 300px;
            outline: none;
            font-family: 'Inter', sans-serif;
        }

        .search-form input[type="text"]:focus {
            border-color: #ce93d8;
        }

        .search-form button {
            background: #ce93d8;
            color: #1a1a2e;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-left: 10px;
            font-family: 'Inter', sans-serif;
        }

        .search-form button:hover {
            background: #e1bee7;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .card-color-bar {
            height: 5px;
        }

        .card-body {
            padding: 25px;
            text-align: center;
        }

        .card-body img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid rgba(255,255,255,0.1);
        }

        .card-body h3 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .card-body .role {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }

        .card-body .skills {
            color: #888;
            font-size: 0.85rem;
        }

        .card-body .skills span {
            display: inline-block;
            background: rgba(255,255,255,0.05);
            padding: 3px 10px;
            border-radius: 12px;
            margin: 3px;
            font-size: 0.8rem;
        }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            color: #666;
            font-size: 1.1rem;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: #555;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

<div class="header">
    <div class="logo-row">
        <img src="https://alaqsa.edu.ps/site/MainPage/Resources/img/logo.png"
             alt="Al-Aqsa University"
             style="width:50px;height:50px;border-radius:10px;object-fit:contain;background:#fff;padding:3px;">
        <span style="color:#ccc;font-weight:600;">Al-Aqsa University</span>
    </div>

    <h1>Profile <span>Card Generator</span></h1>
    <p>Week 11 - Task 01: PHP Arrays, Functions & Loops</p>
</div>

<div class="container">

    <!-- TODO 5: Display stats here -->
    <div class="stats">
        <div class="stat-box">
            <div class="number"><?php echo getTotalPeople($people); ?></div>
            <div class="label">Total People</div>
        </div>

        <div class="stat-box">
            <div class="number"><?php echo getCurrentDate(); ?></div>
            <div class="label">Current Date</div>
        </div>
    </div>

    <!-- TODO 6: Search form -->
    <form class="search-form" method="GET" action="">
        <input type="text"
               name="search"
               placeholder="Search by name..."
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit">Search</button>
    </form>

    <!-- TODO 3: Display cards using foreach -->
    <div class="cards-grid">

        <?php if (count($filteredPeople) > 0) { ?>

            <?php foreach ($filteredPeople as $person) { ?>

                <div class="card">

                    <div class="card-color-bar" style="background: <?php echo $person["color"]; ?>;"></div>

                    <div class="card-body">

                        <img src="<?php echo $person["image"]; ?>" alt="Profile Image">

                        <h3><?php echo $person["name"]; ?></h3>

                        <div class="role"
                             style="color: <?php echo $person["color"]; ?>; background: rgba(255,255,255,0.05);">
                            <?php echo $person["role"]; ?>
                        </div>

                        <!-- TODO 4: Display skills using foreach -->
                        <div class="skills">
                            <?php foreach ($person["skills"] as $skill) { ?>
                                <span><?php echo $skill; ?></span>
                            <?php } ?>
                        </div>

                    </div>
                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="no-results">
                <p>No people found.</p>
            </div>

        <?php } ?>

    </div>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>