<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mess Food Selection</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(to right, #1a1a2e, #16213e, #0f3460);
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
        }
        .container {
            width: 90%;
            max-width: 1200px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .box {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s, background 0.3s;
            cursor: pointer;
        }
        .box:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.3);
        }
        .selected {
            background: rgba(0, 255, 0, 0.5) !important;
        }
        .submit-btn, .back-btn {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn {
            background-color: #28a745;
        }
        .submit-btn:hover {
            background-color: #218838;
        }
        .back-btn {
            background-color: #007bff; /* Blue color */
        }
        .back-btn:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }
        #messStatus {
            font-size: 18px;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-primary">Mess Food Selection for One Month</h2>
        <form id="messForm" action="mess_sebmi.php" method="POST">
            <div class="grid" id="menuContainer"></div>
            <input type="hidden" id="selectedDays" name="selectedDays">
            <p id="messStatus"></p>
            <button type="submit" class="submit-btn">Submit Selections</button>
        </form>
        
        <!-- Back Button -->
        <button type="button" class="back-btn" onclick="goBack()">Back to Home</button>
    </div>

    <script>
        const menu = [];
        const daysOfMonth = 30;
        const weeklyMenu = [
            { breakfast: 'Idli', lunch: 'Rice & Dal', dinner: 'Paneer Curry', snacks: 'Samosa' },
            { breakfast: 'Dosa', lunch: 'Rajma Rice', dinner: 'Mixed Veg', snacks: 'Puff' },
            { breakfast: 'Poha', lunch: 'Chole Bhature', dinner: 'Dal Tadka', snacks: 'Pakora' },
            { breakfast: 'Paratha', lunch: 'Veg Pulao', dinner: 'Aloo Sabzi', snacks: 'Cutlet' },
            { breakfast: 'Upma', lunch: 'Sambar Rice', dinner: 'Baingan Bharta', snacks: 'Bonda' },
            { breakfast: 'Sandwich', lunch: 'Pulao', dinner: 'Palak Paneer', snacks: 'Chips' },
            { breakfast: 'Pancakes', lunch: 'Biryani', dinner: 'Mutter Paneer', snacks: 'Cake' }
        ];

        for (let i = 0; i < daysOfMonth; i++) {
            let dayIndex = i % 7;
            menu.push({ day: `Day ${i + 1}`, ...weeklyMenu[dayIndex] });
        }

        const menuContainer = document.getElementById("menuContainer");
        menu.forEach((item, index) => {
            let box = document.createElement("div");
            box.classList.add("box");
            box.dataset.index = index;
            box.innerHTML = `<h4>${item.day}</h4> <p>${item.breakfast}, ${item.lunch}, ${item.dinner}, ${item.snacks}</p>`;
            box.addEventListener("click", function () {
                this.classList.toggle("selected");
                updateMessStatus();
            });
            menuContainer.appendChild(box);
        });

        function calculateMessCutDays(selectedDays) {
            selectedDays.sort((a, b) => a - b);
            let totalMessCut = 0;
            let validCutDays = [];
            
            let i = 0;
            while (i < selectedDays.length) {
                let start = i;
                while (i + 1 < selectedDays.length && selectedDays[i + 1] === selectedDays[i] + 1) {
                    i++;
                }
                let streakLength = i - start + 1;
                if (streakLength >= 3) {
                    totalMessCut += streakLength;
                    validCutDays.push(...selectedDays.slice(start, i + 1));
                }
                i++;
            }
            
            return { totalMessCut, validCutDays };
        }

        function updateMessStatus() {
            let selectedDays = [...document.querySelectorAll(".box.selected")].map(box => parseInt(box.dataset.index) + 1);
            let { totalMessCut } = calculateMessCutDays(selectedDays);
            document.getElementById("messStatus").innerText = `Total Mess Cut Days: ${totalMessCut}`;
        }

        document.getElementById("messForm").addEventListener("submit", function(event) {
            let selectedDays = [...document.querySelectorAll(".box.selected")].map(box => parseInt(box.dataset.index) + 1);
            let { totalMessCut, validCutDays } = calculateMessCutDays(selectedDays);

            document.getElementById("selectedDays").value = JSON.stringify(validCutDays);
            
            if (totalMessCut === 0) {
                event.preventDefault();
                alert("Mess cut is only allowed for continuous 3 or more days!");
            }
        });

        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
