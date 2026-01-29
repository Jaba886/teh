<?php

/** @var yii\web\View $this */

$this->title = 'Контакты';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-7 mb-3">
        <h1 class="display-2">Наши сотрудники</h1>
        
<?php
$employees = [
    [
        'name' => 'Бархатова Мария Александровна',
        'position' => 'Преподаватель, первая квалификационная категория',
        'photo' => '/images/1.jpg',
        'description' => 'Преподаватель русского языка и литературы. Стаж работы: 15 лет. Автор методических пособий для студентов.'
    ],
    [
        'name' => 'Смирнова Елена Викторовна',
        'position' => 'Старший преподаватель информатики',
        'photo' => '/images/2.jpg',
        'description' => 'Преподаватель информационных систем и программирования. Эксперт в области веб-разработки.'
    ],
    [
        'name' => 'Иванов Алексей Петрович',
        'position' => 'Заведующий отделением',
        'photo' => '/images/3.jpg',
        'description' => 'Кандидат технических наук. Руководитель отделения технических специальностей.'
    ],
    [
        'name' => 'Кузнецова Светлана Анатольевна',
        'position' => 'Преподаватель химических технологий',
        'photo' => '/images/4.jpg',
        'description' => 'Преподаватель химической технологии производства. Высшая квалификационная категория.'
    ],
    [
        'name' => 'Сидоров Дмитрий Николаевич',
        'position' => 'Преподаватель электротехники',
        'photo' => '/images/5.jpg',
        'description' => 'Преподаватель технической эксплуатации электрического оборудования. Инженер-практик.'
    ],
    [
        'name' => 'Васильева Ольга Сергеевна',
        'position' => 'Методист, преподаватель экономики',
        'photo' => '/images/6.jpg',
        'description' => 'Преподаватель экономических дисциплин. Разработчик учебных программ и методических материалов.'
    ],
    [
        'name' => 'Петров Игорь Владимирович',
        'position' => 'Преподаватель нефтегазового дела',
        'photo' => '/images/7.jpg',
        'description' => 'Специалист в области сооружения и эксплуатации газонефтепроводов. Производственный стаж: 20 лет.'
    ],
    [
        'name' => 'Николаева Анна Дмитриевна',
        'position' => 'Преподаватель промышленного оборудования',
        'photo' => '/images/8.jpg',
        'description' => 'Преподаватель монтажа и технического обслуживания промышленного оборудования. Инженер-механик.'
    ]
];

function displayEmployee($employee) {
    echo '<div class="employee">';
    echo '<img src="' . htmlspecialchars($employee['photo']) . '" alt="' . htmlspecialchars($employee['name']) . '">';
    echo '<h3>' . htmlspecialchars($employee['name']) . '</h3>';
    echo '<p class="position">' . htmlspecialchars($employee['position']) . '</p>';
    echo '<p class="description">' . htmlspecialchars($employee['description']) . '</p>';
    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; 
            gap: 25px;  
            max-width: 1200px;
            margin: 0 auto;
        }

        .employee {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 280px;
            transition: transform 0.3s ease;
        }

        .employee:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .employee img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
            border: 3px solid #f0f0f0;
        }

        .employee h3 {
            margin: 10px 0 5px 0;
            color: #2c3e50;
            font-size: 1.2em;
        }

        .employee .position {
            font-style: italic;
            color: #3498db;
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 0.95em;
        }

        .employee .description {
            color: #555;
            text-align: center;
            font-size: 0.9em;
            line-height: 1.5;
            padding: 0 5px;
        }
        
        @media (max-width: 768px) {
            .container {
                gap: 15px;
            }
            
            .employee {
                width: 100%;
                max-width: 300px;
            }
            
            .employee img {
                width: 180px;
                height: 180px;
            }
        }
        
        @media (max-width: 480px) {
            .employee {
                max-width: 100%;
            }
            
            .employee img {
                width: 160px;
                height: 160px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        foreach ($employees as $employee) {
            displayEmployee($employee);
        }
        ?>
    </div>
</body>
</html>
    </div>
  
</div>

<div class="body-content">
    <div class="row">
        <div class="col-lg-4 mb-3">
        </div>
    </div>
</div>
</div>
