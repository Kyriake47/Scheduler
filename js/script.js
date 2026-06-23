// =========================================
// MODAL HANDLING
// =========================================

/*
	Modal
	Add class modal-start.
	Set the window name in data-modal-content to the same name as the file name in the windows directory.
*/

$(document).on('click', '.modal-start', function () {
    var dataAttributes = $(this).data();
    delete dataAttributes.modalContent;
    
    var windowContent = $(this).data('modal-content');
    $.post('modals/' + windowContent + '.php', dataAttributes, function (data) {
        $('.modal-content').html(data);
        $('#modal').modal('show');
    });
});

$(document).on('click', '.modal-close', function () {
    $('#modal').modal('hide');
});

// =========================================
// AJAX
// =========================================

function loadTasks(day) {
	$.ajax({
		url: 'tasks.php',
		data: { day: day },
		type: 'POST',
		dataType: 'json',
		success: function(responseTasks) {
			$('.daily-tasks').html(responseTasks.html);
		}
	});
}

function loadDays() {
	$.get('days-list.php', function(daysData) {
		$('.days-list').html(daysData);
	});
}

function loadChart() {
    $('.chart').load('exercise-chart.php');
	if (typeof initChart === 'function') {
		initChart();
	}
}

function loadChart() {
    $('.chart').load('exercise-chart.php', function () {
        if (typeof initChart === 'function') {
            initChart();
        }
    });
}

/*
	Form
	Add class ajax-submit.
	The form must have an id with the same name as the file in the handling directory.
*/

$(document).on('click', '.ajax-submit', function (event) {
	event.preventDefault();
	var form = $(this).closest('form');
	var formId = form.attr('id');
	var formData = form.serialize();
	var url = 'handlers/' + formId + '.php';
	
	$.ajax({
		url: url,
		data: formData,
		type: 'POST',
		dataType: 'json',
		success: function(responseDays) {
			if(responseDays.type == 'success') {
				$('#modal').modal('hide');
				loadDays();
				loadTasks(responseDays.day);
				
				if (formId == 'change-status') {
					loadChart();
				}
			}
			else {
				alert(responseDays.message)
			}
		},
		error: function(xhr, status, error) {
			alert('Coś poszło nie tak. Spróbuj ponownie później.');
		}
	});
});

$(document).on('click', '.load-tasks-button', function (event) {
	event.preventDefault();
	var day = $(this).data('day');
	loadTasks(day);
});


// =========================================
// CHART.JS
// =========================================

var myChart;

function initChart() {
	const labels = window.chartLabels || [];
	const statusData = window.chartData || [];

	if (myChart) {
		myChart.destroy();
	}

	const ctx = document.getElementById('myChart').getContext('2d');

	myChart = new Chart(ctx, {
		type: 'bar',
		data: {
			labels: labels,
			datasets: [
				{
					label: 'Ukończone',
					data: statusData,
					backgroundColor: 'rgba(118, 117, 255, 0.6)',
					borderColor: 'rgba(118, 117, 255, 1)',
					borderWidth: 1,
					yAxisID: 'y',
				}
			]
		},
		options: {
			responsive: true,
			plugins: {
				title: {
					display: true,
					text: 'Ukończone zadania w tym tygodniu',
					color: '#fff'
				},
				legend: {
					labels: {
						color: '#fff'
					}
				}
			},
			scales: {
				x: {
					ticks: {
						color: '#fff'
					}
				},
				y: {
					beginAtZero: true,
					ticks: {
						color: '#fff'
					},
					title: {
						display: true,
						text: 'Ukończone',
						color: '#fff'
					}
				}
			}
		}
	});
}

document.addEventListener('DOMContentLoaded', function () {
	initChart();
});







