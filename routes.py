from flask import Blueprint, render_template, request, redirect, url_for, session
from database import mysql
from models import add_student, get_student

# Create a Blueprint for student routes
student_bp = Blueprint('student', __name__)

@student_bp.route('/')
def home():
    return render_template('dashboard.html')

@student_bp.route('/register', methods=['GET', 'POST'])
def register():
    if request.method == 'POST':
        name = request.form['name']
        email = request.form['email']
        password = request.form['password']
        room_no = request.form['room_no']

        print(f"Registering: {name}, {email}, {password}, {room_no}")
        
        add_student(name, email, password, room_no)
        return redirect(url_for('student.login'))  # Updated for Blueprint
    
    return render_template('register.html')

@student_bp.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        email = request.form['email']
        password = request.form['password']

        cur = mysql.connection.cursor()
        cur.execute("SELECT * FROM students WHERE email = %s", (email,))
        user = cur.fetchone()
        cur.close()

        if user and user[3] == password:
            session['student_id'] = user[0]
            return redirect(url_for('student.dashboard'))  # Updated for Blueprint

    return render_template('login.html')

@student_bp.route('/dashboard')
def dashboard():
    if 'student_id' in session:
        student = get_student(session['student_id'])
        return render_template('dashboard.html', student=student)
    return redirect(url_for('student.login'))  # Updated for Blueprint
