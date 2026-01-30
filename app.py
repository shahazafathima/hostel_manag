from flask import Flask, render_template, request, redirect, url_for, session
from flask_bcrypt import Bcrypt
from database import mysql
from models import add_student, get_student

app = Flask(__name__)
bcrypt = Bcrypt(app)  # ✅ Initialize bcrypt for password hashing

# ✅ MySQL Configuration (Set before using mysql)
app.config["MYSQL_HOST"] = "localhost"
app.config["MYSQL_USER"] = "your_mysql_user"
app.config["MYSQL_PASSWORD"] = "your_mysql_password"
app.config["MYSQL_DB"] = "hostel_management"
app.config["MYSQL_CURSORCLASS"] = "DictCursor"  # Optional, but recommended

mysql.init_app(app)  # ✅ Initialize MySQL with Flask app

app.secret_key = "your_secret_key"  # ✅ Required for session handling

@app.route('/')
def home():
    if 'student_id' in session:
        student = get_student(session['student_id'])
        if student:
            return render_template('dashboard.html', student=student)
        return "Student not found", 404  
    return redirect(url_for('login'))  # ✅ Redirect to login if not logged in

@app.route('/register', methods=['GET', 'POST'])
def register():
    if request.method == 'POST':
        name = request.form['name']
        email = request.form['email']
        password = request.form['password']
        room_no = request.form['room_no']

        hashed_password = bcrypt.generate_password_hash(password).decode('utf-8')  # ✅ Hash password

        add_student(name, email, hashed_password, room_no)  # ✅ Store hashed password
        return redirect(url_for('login'))
    
    return render_template('register.html')

@app.route('/login', methods=['GET', 'POST'])
def login():
    error = None  # ✅ Add error variable
    if request.method == 'POST':
        student_id = request.form['student_id']
        password = request.form['password']

        cur = mysql.connection.cursor()
        cur.execute("SELECT password FROM students WHERE student_id = %s", (student_id,))
        user = cur.fetchone()
        cur.close()

        if user and bcrypt.check_password_hash(user['password'], password):  # ✅ Secure password verification
            session['student_id'] = student_id  # ✅ Store in session
            return redirect(url_for('dashboard'))
        else:
            error = "Invalid Student ID or Password. Try again!"  # ✅ Improved error message

    return render_template('login.html', error=error)  # ✅ Pass error to template

@app.route('/dashboard')
def dashboard():
    if 'student_id' in session:
        student = get_student(session['student_id'])
        if student:
            return render_template('dashboard.html', student=student)
        return "Student not found", 404  # ✅ This executes only if student is None

    return redirect(url_for('login'))  # ✅ This now runs if no student_id in session

@app.route('/logout')
def logout():
    session.pop('student_id', None)  # ✅ Remove student from session
    return redirect(url_for('login'))  # ✅ Redirect to login page

if __name__ == '__main__':
    app.run(debug=True)
