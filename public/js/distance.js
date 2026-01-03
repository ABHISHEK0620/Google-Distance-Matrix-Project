document.getElementById('distanceForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const origins = document.querySelector('[name="origins"]').value
        .split('\n').filter(Boolean);
    const destinations = document.querySelector('[name="destinations"]').value
        .split('\n').filter(Boolean);

    if (!origins.length || !destinations.length) {
        Swal.fire('Validation Error', 'Please enter origins and destinations', 'warning');
        return;
    }

    Swal.fire({
        title: 'Processing',
        text: 'Calculating distances...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    axios.post('/distance/calculate', {
        origins,
        destinations
    })
        .then(() => pollResult())
        .catch(err => handleError(err));
});

function pollResult() {
    setTimeout(() => {
        axios.get('/distance/result')
            .then(res => {
                if (res.data.status === 'processing') {
                    pollResult();
                } else {
                    Swal.close();
                    renderResults(res.data.data);
                }
            })
            .catch(err => handleError(err));
    }, 2000);
}

function renderResults(data) {
    const box = document.getElementById('resultBox');
    const container = document.getElementById('results');
    container.innerHTML = '';

    data.forEach(item => {
        if (item.error) {
            container.innerHTML += `
                <div class="text-red-600 border p-2 rounded">
                    ❌ ${item.origin} → ${item.destination}: ${item.error}
                </div>`;
        } else {
            container.innerHTML += `
                <div class="border p-2 rounded">
                    ✅ <strong>${item.origin}</strong> → <strong>${item.destination}</strong>
                    <br>Distance: ${item.distance}, Time: ${item.duration}
                </div>`;
        }
    });

    box.classList.remove('hidden');
}

function handleError(err) {
    Swal.fire(
        'Error',
        err.response?.data?.message || 'Something went wrong',
        'error'
    );
}
