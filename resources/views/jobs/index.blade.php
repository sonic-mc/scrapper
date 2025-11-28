@extends('layouts.app')

@section('title', 'Job Dashboard')

@push('styles')
<style>
    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1. 5rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .page-header-content h1 {
        font-size: 1.875rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
    }

    .page-header-content p {
        color: var(--text-muted);
        font-size: 0.95rem;
        margin: 0;
        line-height: 1.5;
    }

    .page-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    /* Card */
    .card {
        background-color: var(--surface);
        border-radius: 1rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-body {
        padding: 1. 5rem;
    }

    /* Filter Form */
    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-secondary);
    }

    .form-control,
    .form-select {
        padding: 0.625rem 0.875rem;
        border: 1. 5px solid var(--border-color);
        border-radius: 0.5rem;
        font-size: 0.9rem;
        transition: var(--transition);
        background-color: var(--surface);
        color: var(--text-primary);
        font-family: inherit;
        width: 100%;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .date-range {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .filter-actions {
        display: flex;
        gap: 0.75rem;
    }

    /* Widget */
    .widget {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.03), rgba(16, 185, 129, 0.03));
        border-radius: 1rem;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        margin-bottom: 1.5rem;
    }

    .widget-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .widget-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .widget-list {
        list-style: none;
        max-height: 320px;
        overflow-y: auto;
        padding-right: 0.5rem;
    }

    . widget-list::-webkit-scrollbar {
        width: 6px;
    }

    . widget-list::-webkit-scrollbar-track {
        background: var(--background);
        border-radius: 3px;
    }

    . widget-list::-webkit-scrollbar-thumb {
        background: var(--border-color);
        border-radius: 3px;
    }

    .widget-list::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    . widget-item {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        transition: var(--transition);
    }

    .widget-item:last-child {
        border-bottom: none;
    }

    .widget-item:hover {
        background-color: rgba(37, 99, 235, 0.05);
        border-radius: 0.5rem;
    }

    .widget-item-title {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .widget-item-meta {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .loading-text {
        text-align: center;
        color: var(--text-muted);
        padding: 2rem;
    }

    /* Table */
    .table-responsive {
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .table thead {
        background-color: var(--background);
        border-bottom: 2px solid var(--border-color);
    }

    .table th {
        padding: 1rem 0.75rem;
        text-align: left;
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.875rem;
        white-space: nowrap;
    }

    .table td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid var(--border-color);
        vertical-align: top;
    }

    .table tbody tr {
        transition: var(--transition);
    }

    .table tbody tr:hover {
        background-color: rgba(37, 99, 235, 0.02);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .job-title {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        font-size: 0.95rem;
    }

    .job-description {
        font-size: 0.85rem;
        color: var(--text-muted);
        line-height: 1.5;
    }

    .company-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    /* Badges */
    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-primary {
        background-color: var(--primary-light);
        color: var(--primary-color);
    }

    .badge-success {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--success-color);
    }

    .badge-secondary {
        background-color: rgba(100, 116, 139, 0.1);
        color: var(--secondary-color);
    }

    .badge-info {
        background-color: rgba(6, 182, 212, 0.1);
        color: var(--info-color);
    }

    .badge-warning {
        background-color: rgba(245, 158, 11, 0.1);
        color: var(--warning-color);
    }

    .badge-light {
        background-color: var(--background);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }

    /* Action buttons in table */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .action-link {
        color: var(--primary-color);
        text-decoration: none;
        font-size: 0.875rem;
        transition: var(--transition);
    }

    .action-link:hover {
        text-decoration: underline;
    }

    . action-link.success {
        color: var(--success-color);
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        padding: 1. 5rem 1rem;
        flex-wrap: wrap;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-muted);
    }

    . empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .empty-state-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 0.95rem;
    }

    /* Responsive design */
    @media (max-width: 1024px) {
        .filter-form {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
        }

        .page-actions {
            width: 100%;
        }

        .page-actions .btn,
        .page-actions form {
            flex: 1;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .date-range {
            grid-template-columns: 1fr;
        }

        .table {
            font-size: 0.85rem;
        }

        . table th,
        .table td {
            padding: 0.75rem 0.5rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="page-header-content">
        <h1>Job Dashboard</h1>
        <p>
            Latest scraped vacancies from VacancyMail, JobsZimbabwe, CVPeople, MyClassifieds, and more.
        </p>
    </div>
    <div class="page-actions">
        <form method="POST" action="{{ route('jobs.scrape.run') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">
                <span aria-hidden="true">⚡</span>
                Run Scraper Now
            </button>
        </form>

        <form method="POST" action="{{ route('jobs.scrape.queue') }}">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">
                <span aria-hidden="true">📋</span>
                Queue Scraper
            </button>
        </form>

        <a href="{{ route('jobs.export.csv', request()->query()) }}"
           class="btn btn-success btn-sm">
            <span aria-hidden="true">📥</span>
            Export CSV
        </a>
    </div>
</div>

{{-- Filters Card --}}
<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('jobs.index') }}" class="filter-form">
            <div class="form-group">
                <label class="form-label" for="keyword">Keyword</label>
                <input type="text" 
                       id="keyword" 
                       name="keyword" 
                       value="{{ request('keyword') }}"
                       class="form-control"
                       placeholder="Title, description... ">
            </div>

            <div class="form-group">
                <label class="form-label" for="company">Company</label>
                <select id="company" name="company" class="form-select">
                    <option value="">Any</option>
                    @foreach($companies as $company)
                        <option value="{{ $company }}" {{ request('company') === $company ? 'selected' : '' }}>
                            {{ $company }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="source">Source</label>
                <select id="source" name="source" class="form-select">
                    <option value="">Any</option>
                    @foreach($sources as $source)
                        <option value="{{ $source }}" {{ request('source') === $source ? 'selected' : '' }}>
                            {{ $source }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="category">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Any</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Date Range</label>
                <div class="date-range">
                    <input type="date" 
                           name="from_date" 
                           value="{{ request('from_date') }}"
                           class="form-control">
                    <input type="date" 
                           name="to_date" 
                           value="{{ request('to_date') }}"
                           class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" style="visibility: hidden;">Actions</label>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary btn-sm" style="flex: 1;">
                        Search
                    </button>
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline btn-sm">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Vue widget --}}
<div class="widget" id="job-widget">
    <div class="widget-header">
        <h2 class="widget-title">
            <span aria-hidden="true">🔥</span>
            Latest Jobs (Live Feed)
        </h2>
        <button class="btn-link" onclick="refreshWidget()">
            <span aria-hidden="true">🔄</span> Refresh
        </button>
    </div>
    <div id="widgetContent">
        <div class="loading-text">Loading latest jobs...</div>
    </div>
</div>

{{-- Job table --}}
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table" role="table">
                <thead>
                    <tr>
                        <th scope="col">Job Title</th>
                        <th scope="col">Company</th>
                        <th scope="col">Location</th>
                        <th scope="col">Remote/On-site</th>
                        <th scope="col">Permanent/Temporary</th>
                        <th scope="col">Date Posted</th>
                        <th scope="col">Source</th>
                        <th scope="col">Category</th>
                        <th scope="col">Date Scraped</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        <tr>
                            <td style="max-width: 260px;">
                                <div class="job-title">
                                    {{ $job->title }}
                                </div>
                                <div class="job-description">
                                    {{ \Illuminate\Support\Str::limit($job->description, 120) }}
                                </div>
                            </td>
                            <td>
                                <span class="company-name">{{ $job->company }}</span>
                            </td>
                            <td>{{ $job->location }}</td>
                            <td>
                                @if($job->is_remote === null)
                                    <span class="badge badge-secondary">Unknown</span>
                                @elseif($job->is_remote)
                                    <span class="badge badge-success">Remote</span>
                                @else
                                    <span class="badge badge-primary">On-site</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $job->employment_type ??  'N/A' }}
                                </span>
                            </td>
                            <td>
                                {{ optional($job->date_posted)->format('Y-m-d') ??  'N/A' }}
                            </td>
                            <td>
                                <span class="badge badge-light">
                                    {{ $job->source }}
                                </span>
                            </td>
                            <td>
                                @if($job->category)
                                    <span class="badge badge-warning">
                                        {{ $job->category }}
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size: 0.85rem;">Uncategorised</span>
                                @endif
                            </td>
                            <td>
                                {{ optional($job->date_scraped)->format('Y-m-d H:i') }}
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if($job->url)
                                        <a href="{{ $job->url }}" target="_blank" class="action-link">
                                            View Job
                                        </a>
                                    @endif
                                    <form method="POST" action="#" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-link action-link success">
                                            Notify Me
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <div class="empty-state-icon" aria-hidden="true">📭</div>
                                    <div class="empty-state-title">No jobs found</div>
                                    <div class="empty-state-text">
                                        Try adjusting filters or run the scraper. 
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jobs->hasPages())
            <div class="pagination">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script>
    const { createApp, ref, onMounted } = Vue;

    const JobListWidget = {
        props: ['apiUrl'],
        setup(props) {
            const jobs = ref([]);
            const loading = ref(false);
            const errorMessage = ref(null);

            const fetchJobs = async () => {
                loading.value = true;
                errorMessage.value = null;
                try {
                    const res = await fetch(props.apiUrl);
                    const data = await res.json();
                    jobs.value = data. data || [];
                } catch (e) {
                    errorMessage. value = 'Failed to load jobs. ';
                } finally {
                    loading.value = false;
                }
            };

            onMounted(fetchJobs);

            return { jobs, loading, errorMessage, fetchJobs };
        },
        template: `
            <div>
                <div v-if="loading" class="loading-text">Loading... </div>
                <div v-else-if="errorMessage" style="text-align: center; color: var(--danger-color); padding: 1rem;">
                    @{{ errorMessage }}
                </div>
                <ul v-else class="widget-list">
                    <li v-for="job in jobs" :key="job.id" class="widget-item">
                        <div class="widget-item-title">@{{ job.title }}</div>
                        <div class="widget-item-meta">
                            <span>@{{ job.company }}</span>
                            <span>•</span>
                            <span>@{{ job.location || 'N/A' }}</span>
                        </div>
                        <div class="widget-item-meta">
                            <span>@{{ job.source }}</span>
                            <span>•</span>
                            <span>@{{ job.date_posted || 'N/A' }}</span>
                        </div>
                    </li>
                </ul>
            </div>
        `
    };

    // Mount Vue app
    createApp({
        components: { 'job-list-widget': JobListWidget }
    }).mount('#job-widget');

    // Refresh widget function
    function refreshWidget() {
        // Trigger Vue component refresh by remounting
        location.reload();
    }

    // Pass API URL from Laravel
    const apiUrl = "{{ route('api.jobs.index') }}";
    
    // Replace the widget content with Vue component
    setTimeout(() => {
        document.getElementById('widgetContent').innerHTML = `
            <job-list-widget api-url="${apiUrl}"></job-list-widget>
        `;
    }, 100);
</script>
@endpush