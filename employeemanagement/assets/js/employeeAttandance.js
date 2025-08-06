$(document).ready(function () {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');

    function getSalary() {
        $.ajax({
            method: "GET",
            url: "../../includes/getEmploye.php",
            data: {
                id: id
            },
            success: function (res) {
                let data = JSON.parse(res).data;
                let salaryData = JSON.parse(res).salary_data;
                console.log(data);

                $(".data").each((i, element) => {
                    let s = $(element).attr("data-name");
                    console.log(s);
                    console.log(data[0]);

                    $(element).text(data[0][s])
                });

                const rows = [];
                let isPaid = false;
                let isCurrentMonth = false;
                let current = String(new Date().getMonth() + 1 ).padStart(2, '0') + "/" + new Date().getFullYear();
                for (const month in salaryData) {
                    if (current == month) isCurrentMonth = true;
                    if (current == month) isPaid = true;

                    const types = salaryData[month];
                    const monthly = parseFloat(types.Monthly?.total || 0);
                    const bonus = parseFloat(types.Bonus?.total || 0);
                    const adjustment = parseFloat(types.Adjustment?.total || 0);
                    const total = monthly + bonus - adjustment;

                    rows.push({
                        month,
                        monthly: monthly.toFixed(2),
                        bonus: bonus.toFixed(2),
                        adjustment: adjustment.toFixed(2),
                        total: total.toFixed(2)
                    });
                }

                if (!isPaid) {
                    rows.push({
                        month: current,
                        monthly: "pending",
                        bonus: "pending",
                        adjustment: "pending",
                        total: "pending"
                    });
                }


                if ($.fn.DataTable.isDataTable("#salary")) {
                    $("#salary").DataTable().destroy();
                    $("#salary").empty();
                }

                let table = $("#salary").DataTable({
                    order: [[1, 'desc']],
                    paging: false,
                    data: rows,
                    columns: [
                        { title: "Month", data: "month" },
                        { title: "Monthly", data: "monthly" },
                        { title: "Bonus", data: "bonus" },
                        { title: "Adjustment", data: "adjustment" },
                        { title: "Total", data: "total" }
                    ],
                    initComplete: function () {
                        if (isCurrentMonth || !isPaid) {
                            $.get("../../includes/getRole.php", function (res) {
                                if (res == "Admin") {
                                    $("#salary_wrapper .dt-layout-start").prepend(`
                                    <button class="btn btn-secondary me-2" id="pay-btn">Pay</button>
                                `);
                                }
                            });


                            $("#salary_wrapper").off("click", "#pay-btn").on("click", "#pay-btn", function () {
                                Swal.fire({
                                    title: 'Add Salary Component',
                                    html: `
                                    <select id="salaryType" class="swal2-input">
                                        <option value="" disabled selected>Select Type</option>
                                        <option value="Monthly">Monthly</option>
                                        <option value="Bonus">Bonus</option>
                                        <option value="Adjustment">Adjustment</option>
                                    </select>
                                    <input type="number" id="salaryAmount" class="swal2-input" placeholder="Enter Amount">
                                `,
                                    focusConfirm: false,
                                    showCancelButton: true,
                                    confirmButtonText: 'Add',
                                    preConfirm: () => {
                                        const type = document.getElementById('salaryType').value;
                                        const amount = document.getElementById('salaryAmount').value;

                                        if (!type || !amount) {
                                            Swal.showValidationMessage('Please fill out both fields');
                                            return false;
                                        }
                                        return { type, amount };
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        $.post("../../includes/paySalary.php", { id: id, ...result.value }, function () {
                                            getSalary();
                                        });
                                    }
                                });
                            });
                        }
                    }
                });
            }
        });
    }

    getSalary();
    $.ajax({
        method: "GET",
        url: "../../includes/getAttandance.php",
        data: {
            id: id,
            type: "chart"
        },
        "success": function (res) {

            let data = JSON.parse(res);
            const attendanceChart = new Chart(document.getElementById('attendanceChart'), {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                        label: 'Days Present',
                        data: data.present,
                        backgroundColor: '#4caf50'
                    }, {
                        label: 'Days Absent',
                        data: data.leave,
                        backgroundColor: '#f44336'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            ticks: {
                                callback: function (value) {

                                    const allowed = [5, 10, 15, 20, 25, 30];
                                    return allowed.includes(value) ? value : '';
                                },
                                stepSize: 1,
                                beginAtZero: true
                            },
                            min: 0,
                            max: 30
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Monthly Attendance'
                        }
                    }
                }
            });


        }
    })

    $("#attendance").DataTable({
        searching: false,
        ordering: false,
        paging: false,
        ajax: {
            url: "../../includes/getAttandance.php",
            data: {
                id: id,
                type: "table"
            },
        },

        columns: [
            {
                data: "year_month_formatted"
            },
            {
                data: "status"
            },
            {
                data: "check_in",
                render: function (data, type, row) {
                    return data ?? "-";
                }
            },
            {
                data: "check_out",
                render: function (data, type, row) {
                    return data ?? "-";
                }
            },
            {
                data: "hours",
                render: function (data, type, row) {
                    // if (!row.check_in || !row.check_out) return "-";

                    // const [inH, inM] = row.check_in.split(":").map(Number);
                    // const [outH, outM] = row.check_out.split(":").map(Number);

                    // const inMinutes = inH * 60 + inM;
                    // const outMinutes = outH * 60 + outM;

                    // const diff = outMinutes - inMinutes;
                    // if (diff < 0) return "Invalid";

                    // const h = Math.floor(diff / 60);
                    // const m = diff % 60;
                    // return `${h}h ${m}m`;
                    return data ?? "-"
                }
            }, {
                data: "reason",
                render: function (data, type, row) {
                    return data ?? "-";
                }
            }


        ]
    })


})
