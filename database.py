from flask import Flask
from flask_mysqldb import MySQL

app = Flask(__name__)  # Initialize Flask app

# MySQL Configuration
app.config['MYSQL_HOST'] = 'localhost'
app.config['MYSQL_USER'] = 'root'
app.config['MYSQL_PASSWORD'] = 'sree'
app.config['MYSQL_DB'] = 'hostel_management'

mysql = MySQL(app)  # Initialize MySQL

@app.route('/test_db')
def test_db():
    return "Database Connection Successful!"
