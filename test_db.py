from database import app, mysql

with app.app_context():
    try:
        cur = mysql.connection.cursor()
        cur.execute("SELECT DATABASE();")
        db_name = cur.fetchone()
        print(f"Connected to database: {db_name}")
    except Exception as e:
        print(f"Database connection error: {e}")
