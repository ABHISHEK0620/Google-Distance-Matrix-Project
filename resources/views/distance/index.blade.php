@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-4 text-gray-700">
            Calculate Distance & Travel Time
        </h2>

        <form id="distanceForm" class="space-y-4">
            <div>
                <label class="font-medium">Origins* (one per line)</label>
                <textarea name="origins" class="w-full border rounded p-2" rows="3"
                    placeholder="Delhi, India&#10;Mumbai, India"></textarea>
            </div>

            <div>
                <label class="font-medium">Destinations* (one per line)</label>
                <textarea name="destinations" class="w-full border rounded p-2" rows="3"
                    placeholder="Jaipur, India&#10;Ahmedabad, India"></textarea>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Calculate
            </button>
        </form>

        <div id="resultBox" class="mt-6 hidden">
            <h3 class="text-xl font-semibold mb-2">Results</h3>
            <div id="results" class="space-y-2"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/distance.js') }}"></script>
@endpush