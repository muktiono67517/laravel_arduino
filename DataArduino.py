import time
import serial
from threading import Thread

# Inisialisasi koneksi serial dengan Arduino
ser = serial.Serial('COM3', 9600, timeout=1)  #  'COM3' dengan port serial yang sesuai

# Variabel global untuk menyimpan data terbaru
latest_data = ""

# Fungsi untuk membaca data dari port serial
def read_serial():
    global latest_data
    while True:
        latest_data = ser.readline().decode().strip()

# Fungsi untuk membaca data terbaru
def get_latest_data():
    return latest_data

# Fungsi untuk memulai thread pembacaan serial
def start_serial_thread():
    serial_thread = Thread(target=read_serial)
    serial_thread.daemon = True  # Jalankan thread sebagai daemon agar bisa dihentikan bersama dengan aplikasi
    serial_thread.start()

# Mulai thread pembacaan serial
start_serial_thread()

# Variabel untuk menyimpan data sebelumnya
previous_data = ""

# Loop untuk mencetak data terbaru dari serial jika berbeda dari data sebelumnya
while True:
    current_data = get_latest_data()
    if current_data != previous_data:
        print(current_data)
        previous_data = current_data
        
        # Menulis data terbaru ke file data.txt
        with open('data.txt', 'w') as file:
            file.write(current_data)
        
    time.sleep(0.01)  # Jeda 1 detik sebelum membaca data berikutnya
