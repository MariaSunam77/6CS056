<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>

    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            class="btn"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            class="btn"
            disabled
        >
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                studentTableRows += `
                    <tr>
                        <td>${escapeHTML(student.id)}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this student?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

        document
            .querySelector('#student-next')
            .addEventListener('click', function() {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document
            .querySelector('#student-previous')
            .addEventListener('click', function() {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        document
            .querySelector('#student-search')
            .addEventListener('input', function() {
                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 400);
            });
    </script>

</x-layouts.app>
