<main class="app__main-content">
    <div class="flex items-center gap-10">
        <h1 class="primary-title">{{ __('common.exams.implementations.heading', ['contact_name' => mb_strtoupper($participation->contact->last_name, 'UTF-8') . ' ' . $participation->contact->first_name, 'exam_name' => $exam->name]) }}</h1>
    </div>
</main>
