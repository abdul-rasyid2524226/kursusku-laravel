# ERD KursusKu

Entitas utama:
- Course: data kursus.
- Participant: data peserta.
- Enrollment: data pendaftaran yang menghubungkan peserta dengan kursus.

Relasi:
- Satu Course memiliki banyak Enrollment.
- Satu Participant memiliki banyak Enrollment.
- Course dan Participant memiliki relasi many-to-many melalui Enrollment.

Kolom penting:
- courses: id, code, name, description, fee, quota, start_date, status.
- participants: id, name, email, phone.
- enrollments: id, participant_id, course_id, status.

Integritas:
- code Course unik.
- email Participant unik.
- participant_id dan course_id adalah foreign key.
- Kombinasi participant_id + course_id unik agar peserta tidak mendaftar dua kali pada kursus yang sama.

Lihat diagram ERD pada README.md. Verifikasi struktur akhir melalui migration dan database lokal.
