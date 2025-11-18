$(document).ready(function () {
    // Automatically show the section based on the 'content' parameter
    showContent(contentToShow);

    // Sidebar toggle functionality
    $('#sidebarToggle').on('click', function () {
        $('#sidebar').toggleClass('collapsed');
        $('#content').toggleClass('expanded');
        $('.navbar').toggleClass('expanded');
    });
});

function showContent(contentType) {
    // Hide all content sections
    $('#infoContent').addClass('d-none');
    $('#scheduleContent').addClass('d-none');
    $('#progressContent').addClass('d-none');
    $('#receiptsContent').addClass('d-none');
    $('#settingsContent').addClass('d-none');
    $('#accountsContent').addClass('d-none');
    $('#accountsEditContent').addClass('d-none');

    // Show the selected content section
    if (contentType === 'info') {
        $('#infoContent').removeClass('d-none');
    } else if (contentType === 'schedule') {
        $('#scheduleContent').removeClass('d-none');
    } else if (contentType === 'progress') {
        $('#progressContent').removeClass('d-none');
        renderChart(chartData);
    } else if (contentType === 'receipts') {
        $('#receiptsContent').removeClass('d-none');
    } else if (contentType === 'settings') {
        $('#settingsContent').removeClass('d-none');
    } else if (contentType === 'accounts') {
        $('#accountsContent').removeClass('d-none');
    }
    else if (contentType === 'accountsEdit') {
        $('#accountsEditContent').removeClass('d-none');
    }

    // Update the active class for the menu items
    $('.sidebar a').removeClass('active'); // Remove active class from all
    $('.sidebar a').each(function() {
        if ($(this).attr('data-content') === contentType) {
            $(this).addClass('active'); // Add active class to the clicked item
        }
    });
}

function renderChart(data) {
    const ctx = document.getElementById('progressChart').getContext('2d');
    const labels = data.map(item => item.date);
    const amounts = data.map(item => item.amount);

    const progressChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Deposit Amount Progress',
                data: amounts,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}