
<x-layouts.app title="Courses">

    <div class="space-y-6">

        <!-- Page Heading -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Courses
            </h1>

            <p class="mt-2 text-gray-600">
                Manage and view all available courses.
            </p>
        </div>

        <!-- Create Course Button -->
        <div>
            <a href="{{ route('courses.create') }}"
               class="inline-block bg-[#d96b27] hover:bg-[#bd5819]
                      text-white font-medium px-5 py-2.5
                      rounded-md transition duration-200
                      focus:outline-none focus:ring-2
                      focus:ring-[#d96b27] focus:ring-offset-2">
                Create Course
            </a>
        </div>

        <!-- Search Courses -->
        <div>
            <label for="course-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full md:max-w-md px-4 py-2.5
                       border border-gray-300 rounded-md
                       bg-white text-gray-900
                       focus:outline-none focus:ring-2
                       focus:ring-blue-500 focus:border-blue-500"
            >
        </div>

        <!-- Course Table -->
        <div class="bg-white rounded-lg shadow-sm
                    border border-gray-200 overflow-x-auto">

            <table class="w-full min-w-[700px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50 transition">

                            <!-- Display numbering starting from 1 -->
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">

                                @can('manage-course', $course)

                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('courses.show', $course) }}"
                                           class="text-blue-600 hover:text-blue-800 font-medium">
                                            View
                                        </a>

                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="text-green-600 hover:text-green-800 font-medium">
                                            Edit
                                        </a>

                                        <x-delete-form
                                            :action="route('courses.destroy', $course)"
                                        />

                                    </div>

                                @else

                                    <span class="text-gray-500">
                                        View only
                                    </span>

                                @endcan

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- Course Search JavaScript -->
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {

                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7"
                                class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Number search results starting from 1
                courses.forEach((course, index) => {
                    courseResults.innerHTML += buildTableRow(course, index + 1);
                });

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="px-4 py-6 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 400);

        });

        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);

        }

        function buildTableRow(course, displayNumber) {

            let actions = 'View only';

            if (course.can_manage) {

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                actions = `
                    <div class="flex items-center gap-3">

                        <a href="/courses/${course.id}"
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit"
                           class="text-green-600 hover:text-green-800 font-medium">
                            Edit
                        </a>

                        <form action="/courses/${course.id}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden"
                                   name="_token"
                                   value="${csrfToken}"
                                   autocomplete="off">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit"
                                    class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </button>

                        </form>

                    </div>
                `;
            }

            return `
                <tr class="hover:bg-gray-50 transition">

                    <!-- Display row number, not database ID -->
                    <td class="px-4 py-3 whitespace-nowrap">
                        ${displayNumber}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeHTML(course.name)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeHTML(course.duration)} weeks
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeHTML(course.difficulty)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${course.is_active ? 'Yes' : 'No'}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${actions}
                    </td>

                </tr>
            `;
        }

    </script>

</x-layouts.app>
