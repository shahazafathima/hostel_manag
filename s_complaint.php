<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Complaint Form</title>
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
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-primary">Student Complaint Form</h2>
        <form id="complaintForm">
            <div class="mb-3">
                <label class="form-label">Category of Issue</label>
                <select id="category" class="form-control" required>
                    <option value="Mess Issues">Mess Issues</option>
                    <option value="Attendance Issues">Attendance Issues</option>
                    <option value="Facility Issues">Facility Issues</option>
                    <option value="Infrastructure Issues">Infrastructure Issues</option>
                    <option value="Technical Issues">Technical Issues</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-3" id="subcategoryDiv">
                <label class="form-label">Specific Issue</label>
                <select id="subcategory" class="form-control" required></select>
            </div>
            <div class="mb-3">
                <label class="form-label">Describe Your Issue</label>
                <textarea id="description" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-danger w-100">Submit Complaint</button>
        </form>
        <button onclick="goBack()" class="btn btn-primary w-100">Go Back</button>
        <h3 class="text-primary mt-5">Submitted Complaints</h3>
        <ul id="complaintList" class="list-group mt-3"></ul>
    </div>
    <script>
        function goBack() {
            window.history.back();
        }
        
        const issueCategories = {
            "Mess Issues": ["Food Quality", "Hygiene", "Service Timing", "Menu Variety"],
            "Attendance Issues": ["Proxy Attendance", "Wrong Attendance Marked"],
            "Facility Issues": ["Fan Issues", "Light Issues", "Switch Board Issues", "Washroom Cleanliness"],
            "Infrastructure Issues": ["Hostel Room Maintenance", "Common Area Cleanliness"],
            "Technical Issues": ["WiFi Issues", "Portal Access Issues", "Login Problems"],
            "Other": ["General Complaint"]
        };

        document.getElementById("category").addEventListener("change", function () {
            let subcategory = document.getElementById("subcategory");
            subcategory.innerHTML = "";
            issueCategories[this.value].forEach(issue => {
                let option = document.createElement("option");
                option.value = issue;
                option.textContent = issue;
                subcategory.appendChild(option);
            });
        });
        
        document.getElementById("category").dispatchEvent(new Event("change"));
        
        document.getElementById("complaintForm").addEventListener("submit", function (event) {
            event.preventDefault();
            
            let studentId = prompt("Enter your Student ID:");  
            if (!studentId) return;

            let category = document.getElementById("category").value;
            let subcategory = document.getElementById("subcategory").value;
            let description = document.getElementById("description").value;
            
            let formData = new FormData();
            formData.append("student_id", studentId);
            formData.append("category", category);
            formData.append("subcategory", subcategory);
            formData.append("description", description);

            fetch("submit_complaint.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    document.getElementById("complaintForm").reset();
                    document.getElementById("category").dispatchEvent(new Event("change"));
                    loadComplaints(); 
                }
            })
            .catch(error => console.error("Error:", error));
        });

        function loadComplaints() {
            fetch("fetch_complaints.php")
            .then(response => response.json())
            .then(complaints => {
                let complaintList = document.getElementById("complaintList");
                complaintList.innerHTML = "";
                complaints.forEach(complaint => {
                    let listItem = document.createElement("li");
                    listItem.classList.add("list-group-item");
                    listItem.innerHTML = `<strong>${complaint.category} - ${complaint.subcategory}:</strong> ${complaint.description} <br> <small>Status: ${complaint.status}</small>`;
                    complaintList.appendChild(listItem);
                });
            })
            .catch(error => console.error("Error:", error));
        }

        document.addEventListener("DOMContentLoaded", loadComplaints);
    </script>
</body>
</html>