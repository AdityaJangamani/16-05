import mysql.connector

DB_CONFIG = {
    "host":     "localhost",
    "user":     "root",
    "password": "",
    "database": "hr_ai_system",
}

def migrate():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        cursor = conn.cursor()

        print("Checking for missing columns...")

        # Add age to employees
        try:
            cursor.execute("ALTER TABLE employees ADD COLUMN age INT DEFAULT 30;")
            print("Added 'age' column to 'employees'.")
        except mysql.connector.Error as err:
            if err.errno == 1060: # Duplicate column name
                print("'age' column already exists.")
            else:
                print(f"Error adding 'age': {err}")

        # Add job_satisfaction to employees
        try:
            cursor.execute("ALTER TABLE employees ADD COLUMN job_satisfaction INT DEFAULT 3;")
            print("Added 'job_satisfaction' column to 'employees'.")
        except mysql.connector.Error as err:
            if err.errno == 1060:
                print("'job_satisfaction' column already exists.")
            else:
                print(f"Error adding 'job_satisfaction': {err}")

        # Add years_at_company to employees
        try:
            cursor.execute("ALTER TABLE employees ADD COLUMN years_at_company DECIMAL(5,2) DEFAULT 1.0;")
            print("Added 'years_at_company' column to 'employees'.")
        except mysql.connector.Error as err:
            if err.errno == 1060:
                print("'years_at_company' column already exists.")
            else:
                print(f"Error adding 'years_at_company': {err}")
                
        # Add has_left and left_date to employees
        try:
            cursor.execute("ALTER TABLE employees ADD COLUMN has_left BOOLEAN DEFAULT FALSE;")
            print("Added 'has_left' column to 'employees'.")
        except mysql.connector.Error as err:
            if err.errno == 1060:
                pass

        try:
            cursor.execute("ALTER TABLE employees ADD COLUMN left_date DATE;")
            print("Added 'left_date' column to 'employees'.")
        except mysql.connector.Error as err:
            if err.errno == 1060:
                pass

        # Add hours_worked_per_week to performance
        try:
            cursor.execute("ALTER TABLE performance ADD COLUMN hours_worked_per_week INT DEFAULT 40;")
            print("Added 'hours_worked_per_week' column to 'performance'.")
        except mysql.connector.Error as err:
            if err.errno == 1060:
                print("'hours_worked_per_week' column already exists.")
            else:
                print(f"Error adding 'hours_worked_per_week': {err}")

        conn.commit()
        cursor.close()
        conn.close()
        print("Migration complete. You can now run train_from_db.py")

    except Exception as e:
        print(f"Connection failed: {e}")

if __name__ == "__main__":
    migrate()
