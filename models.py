from database import mysql

def add_student(name, email, password, room_no):
    cur = mysql.connection.cursor()
    cur.execute("INSERT INTO students (name, email, password_hash, room_no) VALUES (%s, %s, %s, %s)",
                (name, email, password, room_no))
    mysql.connection.commit()
    cur.close()

def get_student(student_id):
    cur = mysql.connection.cursor()
    cur.execute("SELECT * FROM students WHERE student_id = %s", (student_id,))
    student = cur.fetchone()
    cur.close()
    return student
