<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Appointment System</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-4 text-red-600 !important">My Schedule</h1>
        <div id="calendar"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                editable: true,
                selectable: true,
                events: '/events', // Endpoint ambil data

                // Fitur Tambah Appointment (Click pada tanggal)
                select: async function(info) {
                    const title = prompt('Masukkan Judul Appointment:');
                    if (title) {
                        try {
                            const response = await axios.post('/events', {
                                title: title,
                                start: info.startStr,
                                end: info.endStr
                            });
                            calendar.addEvent(response.data);
                        } catch (error) {
                            alert('Gagal menyimpan.');
                        }
                    }
                    calendar.unselect();
                },

                // Fitur Update (Drag & Drop) pindah tanggal
                eventDrop: async function(info) {
                    let start = info.event.startStr;
                    let end = info.event.endStr || start;
                    try {
                        await axios.put(`/events/${info.event.id}`, {
                            title: info.event.title,
                            start: start,
                            end: end
                        });
                        console.log('jadwal berhasil dipindah');
                    } catch (error) {
                        alert('gagal memindahkan jadwal');
                        info.revert();
                    }
                },

                // Fitur Resize (Tambah/Kurangi hari)
                eventResize: async function(info) {
                    let start = info.event.startStr;
                    let end = info.event.endStr;

                    try {
                        await axios.put(`/events/${info.event.id}`, {
                            title: info.event.title,
                            start: start,
                            end: end
                        });
                        console.log('durasi berhasil diubah');
                    } catch (error) {
                        alert('gagal mengubah durasi');
                        info.revert();
                    }
                },

                // Fitur Edit atau Hapus (Click pada event)
                eventClick: async function(info) {
                    // Ambil judul lama
                    const oldTitle = info.event.title;

                    // Tampilkan prompt untuk mengubah nama
                    const newTitle = prompt('Ubah Nama Appointment (Kosongkan untuk menghapus):',
                        oldTitle);

                    // 1. Jika User menekan "Cancel" pada prompt
                    if (newTitle === null) return;

                    // 2. Jika User memasukkan nama baru
                    if (newTitle.trim() !== "") {
                        try {
                            const response = await axios.put(`/events/${info.event.id}`, {
                                title: newTitle,
                                // Tetap kirim tanggal agar tidak berubah di database
                                start: info.event.startStr,
                                end: info.event.endStr
                            });

                            // Update tampilan di kalender tanpa reload
                            info.event.setProp('title', newTitle);
                            alert('Nama berhasil diubah!');
                        } catch (error) {
                            alert('Gagal mengubah nama.');
                            console.error(error);
                        }
                    }
                    // 3. Jika User mengosongkan input dan menekan OK (Asumsi ingin menghapus)
                    else {
                        if (confirm("Apakah Anda yakin ingin menghapus jadwal ini?")) {
                            try {
                                await axios.delete(`/events/${info.event.id}`);
                                info.event.remove();
                                alert('Jadwal dihapus.');
                            } catch (error) {
                                alert('Gagal menghapus.');
                            }
                        }
                    }
                }
            });
            calendar.render();
        });
    </script>
</body>

</html>
