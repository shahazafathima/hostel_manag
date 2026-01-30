<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Receipt Upload</title>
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
            max-width: 600px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.3);
        }
        .form-control, .btn {
            border-radius: 8px;
        }
        .btn-success {
            background-color: #28a745;
            border: none;
            transition: 0.3s;
        }
        .btn-success:hover {
            background-color: #218838;
        }
        .btn-primary {
            margin-top: 10px;
            background-color: #f05454;
            border: none;
        }
        .btn-primary:hover {
            background-color: #d43f3f;
        }
        table {
            width: 100%;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        th {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-primary">Upload Fee Receipt</h2>
        <form id="receiptForm">
            <div class="mb-3">
                <label class="form-label">Select Year</label>
                <input type="number" id="year" class="form-control" value="2024" min="2000" max="2100" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Select Month</label>
                <select id="month" class="form-control" required>
                    <option value="January">January</option>
                    <option value="February">February</option>
                    <option value="March">March</option>
                    <option value="April">April</option>
                    <option value="May">May</option>
                    <option value="June">June</option>
                    <option value="July">July</option>
                    <option value="August">August</option>
                    <option value="September">September</option>
                    <option value="October">October</option>
                    <option value="November">November</option>
                    <option value="December">December</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Upload Receipt</label>
                <input type="file" id="receiptFile" class="form-control" accept="image/*,.pdf" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Upload</button>
        </form>
        
        <!-- Updated Back Button -->
        <button onclick="goBack()" class="btn btn-primary w-100">Go Back to Home</button>
        
        <h3 class="text-primary mt-5">Uploaded Receipts</h3>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Year</th>
                    <th>Month</th>
                    <th>Receipt</th>
                </tr>
            </thead>
            <tbody id="receiptTableBody"></tbody>
        </table>
        
        <h3 class="text-primary mt-5">Fee Payment Status</h3>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="feeStatusTableBody"></tbody>
        </table>
    </div>

    <script>
        function loadReceipts() {
            fetch("fetch_receipts.php")
            .then(response => response.json())
            .then(data => {
                let tableBody = document.getElementById("receiptTableBody");
                tableBody.innerHTML = "";
                data.forEach(receipt => {
                    let newRow = `<tr>
                                    <td>${receipt.year}</td>
                                    <td>${receipt.month}</td>
                                    <td><a href="${receipt.receipt_path}" target="_blank" class="text-warning">View Receipt</a></td>
                                  </tr>`;
                    tableBody.innerHTML += newRow;
                });
            })
            .catch(error => console.error("Error fetching receipts:", error));
        }

        function loadFeeStatus() {
            fetch("fee_records.php")
            .then(response => response.json())
            .then(data => {
                let tableBody = document.getElementById("feeStatusTableBody");
                tableBody.innerHTML = "";
                data.forEach(student => {
                    let row = `<tr>
                                    <td>${student.student_id}</td>
                                    <td>${student.name}</td>
                                    <td class="${student.status === 'Paid' ? 'text-success' : 'text-danger'}">${student.status}</td>
                               </tr>`;
                    tableBody.innerHTML += row;
                });
            })
            .catch(error => console.error("Error fetching fee status:", error));
        }

        document.getElementById("receiptForm").addEventListener("submit", function(event) {
            event.preventDefault();
            let formData = new FormData();
            formData.append("student_id", "10"); // Replace with actual student ID
            formData.append("year", document.getElementById("year").value);
            formData.append("month", document.getElementById("month").value);
            formData.append("receiptFile", document.getElementById("receiptFile").files[0]);
            fetch("upload_receipt.php", { method: "POST", body: formData })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload();
                
            })
            .catch(error => console.error("Fetch Error:", error));
        });

        function goBack() {
            window.location.href = "studentboxes.php"; // Replace with the actual home page filename
        }

        window.onload = function() {
            loadReceipts();
            loadFeeStatus();
        };
    </script>
</body>
</html>
 