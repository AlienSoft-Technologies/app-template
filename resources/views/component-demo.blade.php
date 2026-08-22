{{-- TEMPORARY demo page for the new UI primitives. Delete after verification. --}}
<!DOCTYPE html>
<html lang="en" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="app-body min-h-screen bg-white p-6 dark:bg-navy-950">
        <div class="mx-auto flex max-w-5xl flex-col gap-10">
            <div class="flex items-center justify-between">
                <flux:heading size="xl">Component demo</flux:heading>
                <x-button sm outline secondary x-data x-on:click="document.documentElement.classList.toggle('dark')">
                    Toggle theme
                </x-button>
            </div>

            {{-- Tabs --}}
            <section>
                <x-tabs :tabs="[
                    ['label' => 'My Account', 'icon' => 'user', 'href' => '#account', 'current' => true],
                    ['label' => 'Team Members', 'icon' => 'users', 'href' => '#team', 'badge' => 4],
                    ['label' => 'Billing', 'icon' => 'credit-card', 'href' => '#billing'],
                    ['label' => 'Notifications', 'icon' => 'bell', 'href' => '#notifications'],
                ]" />
            </section>

            {{-- Stats --}}
            <section>
                <x-stats :cols="3">
                    <x-stat icon="users" title="Total Subscribers" value="71,897" change="122" change-direction="up" href="#" />
                    <x-stat icon="envelope-open" title="Avg. Open Rate" value="58.16%" change="5.4%" change-direction="up" href="#" />
                    <x-stat icon="cursor-arrow-rays" title="Avg. Click Rate" value="24.57%" change="-3.2%" href="#" />
                </x-stats>
            </section>

            {{-- Description list --}}
            <section>
                <x-description-list title="Applicant Information" subtitle="Personal details and application.">
                    <x-description-list.item label="Full name">Margot Foster</x-description-list.item>
                    <x-description-list.item label="Application for">Backend Developer</x-description-list.item>
                    <x-description-list.item label="Email address">margotfoster@example.com</x-description-list.item>
                    <x-description-list.item label="Salary expectation">$120,000</x-description-list.item>
                    <x-description-list.item label="About" stacked>
                        Fugiat ipsum ipsum deserunt culpa aute sint do nostrud anim incididunt cillum culpa consequat.
                    </x-description-list.item>
                </x-description-list>
            </section>

            {{-- List container --}}
            <section>
                <x-list-container title="Team members" subtitle="People with access to this project.">
                    <x-list-container.item title="Leslie Alexander" icon="user" href="#">leslie.alexander@example.com</x-list-container.item>
                    <x-list-container.item title="Michael Foster" icon="user" href="#">michael.foster@example.com</x-list-container.item>
                    <x-list-container.item title="Dries Vincent" icon="user">
                        dries.vincent@example.com
                        <x-slot name="action">
                            <x-button sm outline secondary>Manage</x-button>
                        </x-slot>
                    </x-list-container.item>
                </x-list-container>
            </section>

            {{-- Timeline --}}
            <section>
                <flux:heading size="lg" class="mb-4">Timeline</flux:heading>
                <x-card>
                    <x-timeline>
                        <x-timeline.item icon="user" :timestamp="now()->subDays(21)" title="Applied">
                            Applied to <a href="#" class="font-medium text-neutral-900 dark:text-white">Front End Developer</a>
                        </x-timeline.item>
                        <x-timeline.item icon="hand-thumb-up" color="info" :timestamp="now()->subDays(19)" title="Advanced to phone screening">
                            by <a href="#" class="font-medium text-neutral-900 dark:text-white">Bethany Blake</a>
                        </x-timeline.item>
                        <x-timeline.item icon="check" color="success" :timestamp="now()->subDays(13)" title="Completed phone screening">
                            with <a href="#" class="font-medium text-neutral-900 dark:text-white">Martha Gardner</a>
                        </x-timeline.item>
                        <x-timeline.item icon="exclamation-triangle" color="warning" :timestamp="now()->subDays(6)" title="Reference check pending">
                            awaiting response from <a href="#" class="font-medium text-neutral-900 dark:text-white">2 references</a>
                        </x-timeline.item>
                        <x-timeline.item icon="x-mark" color="danger" :timestamp="now()->subDays(2)" title="Interview rescheduled">
                            by <a href="#" class="font-medium text-neutral-900 dark:text-white">Katherine Snyder</a>
                        </x-timeline.item>
                        <x-timeline.item avatar="https://i.pravatar.cc/64?img=12" :timestamp="now()->subDay()" title="Note added">
                            Looks like a strong candidate — moving to final round.
                        </x-timeline.item>
                    </x-timeline>
                </x-card>
            </section>

            {{-- Charts --}}
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <x-chart
                    title="Visitors"
                    description="Last 14 days"
                    :series="[['name' => 'Visitors', 'data' => [175, 210, 265, 225, 250, 300, 246]]]"
                    :categories="['26 Jun', '28 Jun', '30 Jun', '2 Jul', '4 Jul', '6 Jul', '8 Jul']"
                />

                <x-chart
                    type="area"
                    title="Stock price"
                    value-prefix="$"
                    :series="[['name' => 'Price', 'data' => [250, 310, 420, 380, 510, 940, 3900]]]"
                    :categories="['10', '11', '12', '13', '14', '15', '18']"
                />

                <x-chart
                    title="Social share"
                    markers
                    value-suffix="%"
                    :categories="['2021', '2022', '2023', '2024', '2025']"
                    :series="[
                        ['name' => 'Instagram', 'data' => [31, 36, 59, 43, 37]],
                        ['name' => 'Twitter', 'data' => [26, 19, 22, 11, 18]],
                        ['name' => 'Facebook', 'data' => [21, 14, 9, 16, 13]],
                    ]"
                />

                <x-chart
                    type="bar"
                    title="Browser usage"
                    :categories="['2020', '2021', '2022', '2023', '2024', '2025']"
                    :series="[
                        ['name' => 'Chrome', 'data' => [39, 35, 43, 41, 38, 52]],
                        ['name' => 'Firefox', 'data' => [40, 36, 37, 46, 45, 26]],
                        ['name' => 'Safari', 'data' => [24, 25, 34, 23, 34, 22]],
                    ]"
                />

                <x-chart
                    type="bar"
                    stacked
                    title="Number of orders"
                    :categories="['Beauty', 'Books', 'Clothes', 'Garden', 'Pets', 'Sports', 'Toys']"
                    :series="[
                        ['name' => 'Online', 'data' => [440, 350, 580, 360, 590, 435, 490]],
                        ['name' => 'Retail', 'data' => [180, 200, 300, 150, 250, 290, 160]],
                        ['name' => 'Wholesale', 'data' => [155, 185, 210, 165, 105, 150, 250]],
                    ]"
                />

                <x-chart
                    type="bar"
                    horizontal
                    data-labels
                    title="Top countries"
                    :series="[['name' => 'Users', 'data' => [1380, 1200, 1100, 690, 580, 470]]]"
                    :categories="['Germany', 'China', 'United States', 'Japan', 'France', 'Italy']"
                />

                <x-chart
                    title="Team performance"
                    markers
                    toolbar
                    class="lg:col-span-2"
                    :categories="['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct']"
                    :series="[
                        ['name' => 'Team A', 'type' => 'bar', 'data' => [22, 27, 13, 22, 37, 21, 44, 22]],
                        ['name' => 'Team B', 'type' => 'area', 'data' => [44, 67, 22, 43, 30, 41, 56, 27]],
                        ['name' => 'Team C', 'type' => 'line', 'data' => [33, 30, 45, 35, 64, 52, 59, 36]],
                    ]"
                />

                <x-chart
                    title="Today vs yesterday"
                    class="lg:col-span-2"
                    :dash-array="[0, 6]"
                    :colors="['#3b82f6', '#9ca3af']"
                    :categories="['08', '09', '10', '11', '12', '13', '14', '15', '16', '17', '18']"
                    :series="[
                        ['name' => 'Today', 'data' => [650, 1300, 1700, 1900, 2600, 3200, 3300, 3950, 4050, 4300, 4600]],
                        ['name' => 'Yesterday', 'data' => [300, 550, 1100, 1550, 2100, 2400, 2700, 3000, 3400, 3900, 4650]],
                    ]"
                />
            </section>
        </div>

        @fluxScripts
    </body>
</html>
