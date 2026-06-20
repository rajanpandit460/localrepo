const sidebar = document.getElementById('appSidebar');
const toggleBtn = document.getElementById('sidebarToggle');
const dashboardMain = document.querySelector('.dashboard-main');

toggleBtn.addEventListener('click', () => {

    if(window.innerWidth <= 991){
        sidebar.classList.toggle('show');
        return;
    }

    sidebar.classList.toggle('collapsed');
    dashboardMain.classList.toggle('sidebar-collapsed');
    toggleBtn.classList.toggle('active');

});

// 
document.addEventListener('DOMContentLoaded', function () {

    var options = {
        series: [{
            data: [75000, 60000, 15000]
        }],

        chart: {
            type: 'bar',
            height: 320,
            toolbar: {
                show: false
            },
            fontFamily: 'Inter, sans-serif'
        },

        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                barHeight: '45%',
                distributed: true
            }
        },

        colors: [
            '#7ca3ff',
            '#48d1c5',
            '#EF4444'
        ],

        dataLabels: {
            enabled: true,
            style: {
                fontSize: '14px',
                fontWeight: 600
            },
            formatter: function(val) {
                return '₹' + val.toLocaleString();
            }
        },

        xaxis: {
            categories: [
                'This Month Fees',
                'Received Fees',
                'Pending Fees'
            ],
            labels: {
                style: {
                    fontSize: '14px',
                    fontWeight: 500
                }
            }
        },

        yaxis: {
            labels: {
                style: {
                    fontSize: '14px',
                    fontWeight: 500
                }
            }
        },

        legend: {
            show: false
        },

        grid: {
            borderColor: '#e5e7eb'
        }
    };

    new ApexCharts(
        document.querySelector("#feesChart"),
        options
    ).render();

});

// Expenses

var options = {
    series: [{
        data: [125000, 100000, 75000]
    }],

    chart: {
        type: 'bar',
        height: 320,
        toolbar: {
            show: false
        },
        fontFamily: 'Inter, sans-serif',
        
    },

    colors: ['#48d1c5', '#7ca3ff', '#ffb846'],

    plotOptions: {
        bar: {
            distributed: true,
            borderRadius: 0,
            columnWidth: '70%'
        }
    },

    dataLabels: {
        enabled: false
    },

    legend: {
        show: false
    },

    xaxis: {
        categories: ['Jan', 'Feb', 'Mar'],
        labels: {
            show: false,
            style: {
                fontSize: '14px',
                fontWeight: 500
            }
        }
    },

    yaxis: {
        min: 0,
        max: 150000,
        tickAmount: 6,
        labels: {
            formatter: function(val) {
                return (val / 1000) + 'k';
            },
            style: {
                fontSize: '14px',
                fontWeight: 500
            }
        }
    },

    grid: {
        borderColor: '#e5e7eb'
    }
};

new ApexCharts(
    document.querySelector("#expenseChart"),
    options
).render();


