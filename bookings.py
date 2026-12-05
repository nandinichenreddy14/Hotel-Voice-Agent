"""
Print the currently available rooms:  python bookings.py

Kept as a convenience script. It reuses services/booking.py instead of keeping
its own copy of the file-reading code.
"""

from services.booking import show_rooms

if __name__ == "__main__":
    show_rooms()
