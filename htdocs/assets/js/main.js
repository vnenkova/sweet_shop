$(document).ready(function () {

	let selected_user = null;

	function showOrders()
	{
		$.get("api/get_orders.php", 
			{
				user_id: selected_user
			},
			 function (response) {
				$("table tbody").html(response);
			});
	}

	showOrders();

	$("#regBtn").on("click", function (e) {
		e.preventDefault();
		let recaptchaToken = grecaptcha.getResponse();
		$.post("api/register.php", 
			{
				first_name: $("#fname").val(),
				last_name: $("#lname").val(),
				email: $("#email").val(),
				address: $("#addr").val(),
				password: $("#pass").val(),
				password_confirmation: $("#pass_conf").val(),
				recaptcha: recaptchaToken
			},
			function (response) {
				let data = JSON.parse(response);
				if (data.status == "error") {
					grecaptcha.reset();
					Swal.fire({
						title: "Грешка!", 
						text: data.message, 
						icon: "error", 
						confirmButtonColor: "#a380c9"
					});
				} else if (data.status == "success") {
					Swal.fire({
						title: "Успех!", 
						text: data.message, 
						icon: "success",
						confirmButtonColor: "#a380c9"
					}).then(() => { location.href = "login.php" });
				}
			}
		);
	});

	$("#loginBtn").on("click", function (e) {
		e.preventDefault();
		let recaptchaToken = grecaptcha.getResponse();
		$.post("api/login.php", 
			{
				email: $("#email").val(),
				password: $("#pass").val(),
				remember: $("#remember").is(":checked") ? 1 : 0,
				recaptcha: recaptchaToken
			},
			function (response) {
				let data = JSON.parse(response);
				if (data.status == "error") {
					grecaptcha.reset();
					Swal.fire({
						title: "Грешка!", 
						text: data.message, 
						icon: "error",
						confirmButtonColor: "#a380c9"
					});
					grecaptcha.reset();
				} else if (data.status == "success") {
					Swal.fire({
						title: "Добре дошли!", 
						text: data.message, 
						icon: "success",
						confirmButtonColor: "#a380c9",
						backdrop: `
							rgba(78,0,123,0.4)
						    url("images/nyan-cat.gif")
						    left center
						    no-repeat
						  `
					}).then(() => { location.href = "profile.php" });
				}
			}
		);
	});

	$("#logoutLink").on("click", function (e) {
	    e.preventDefault();
	    Swal.fire({
	        title: "Сигурни ли сте, че искате да излезете?",
	        showCancelButton: true,
	        cancelButtonText: "Не",
	        confirmButtonText: "Да",
	    }).then((result) => {
	        if (result.isConfirmed) {
	            $.post("api/logout.php", function(response) {
	                let data = JSON.parse(response);
	                if (data.status === "success") {
	                    Swal.fire({
	                        title: "Довиждане!",
	                        text: data.message,
	                        icon: "success",
	                        confirmButtonColor: "#a380c9"
	                    }).then(() => {
	                        location.href = "login.php";
	                    });
	                }
	            });
	        }
	    });
	});

	$("#editAddress").on("click", function () {
		$.post("api/profile.php",
			{
				address: $("#address").val(),
			},
			function (response) {
				let data = JSON.parse(response);
				if (data.status == "error") {
					Swal.fire({
						title: "Грешка!",
						text: data.message,
						icon: "error",
						confirmButtonColor: "#a380c9"
					});
				} else if (data.status == "success") {
					Swal.fire({
						title: "Готово!",
						text: data.message,
						icon: "success",
						confirmButtonColor: "#a380c9"
					});
				}
			}
		);
	});

	$(".order").on("click", function() {
		let product_id = $(this).data("id");
		let sum = $(this).data("price");
		$.post("api/order.php", 
			{
				product_id: product_id,
				sum: sum
			},
			function (response) {
				let data = JSON.parse(response);
				if (data.status == "error") {
					Swal.fire({
						title: "Грешка!",
						text: data.message,
						icon: "error",
						confirmButtonColor: "#a380c9"
					});
				} else if (data.status == "success") {
					Swal.fire({
						title: "Успешна поръчка!",
						text: data.message,
						icon: "success",
						confirmButtonColor: "#a380c9"
					});
					showOrders();
				}
			}
		);
	});

	$("#filterBtn").on("click", function() {
		let user_id = $("#customer_select").val();
		if (!user_id) {
			selected_user = null;
			showOrders();
		} else {
			selected_user = user_id;
			showOrders();
		}
	});

	$("table").on("click", ".editOrder", function () {
		let row = $(this).closest("tr");
		let status = row.find('.status');
		let currentStatus = status.data("status");
		if ($(this).val() == "Редактирай") {
			$(this).val("Запази");
			status.html(
				`
					<select class="status-select" data-id="${$(this).data("id")}" style="font-size:16pt">
						<option value="0" ${currentStatus == 0 ? "selected" : ""}>Обработва се</option>
						<option value="1" ${currentStatus == 1 ? "selected" : ""}>Доставена</option>
					</select>
				`
			);
		} else {
			let select = row.find(".status-select");
			$.post("api/update_orders.php", 
				{
					id: select.data("id"),
					status: select.val()
				},
				function(response) {
					let data = JSON.parse(response);
					if (data.status == "error") {
						Swal.fire({
							title: "Грешка!",
							text: data.message,
							icon: "error",
							confirmButtonColor: "#a380c9"
						});
					} else if (data.status == "success") {
						Swal.fire({
							title: "Успех!",
							text: data.message,
							icon: "success",
							confirmButtonColor: "#a380c9"
						});
						showOrders();
					}
					
				}
			);
			$(this).val("Редактирай");
		}
	});

	$("table").on("click", ".deleteOrder", function() {
		Swal.fire({
	        title: "Сигурни ли сте, че искате да изтриете тази поръчка?",
	        showCancelButton: true,
	        cancelButtonText: "Не",
	        confirmButtonText: "Да",
	    }).then((result) => {
	        if (result.isConfirmed) {
	            $.post("api/delete_orders.php", 
		            {
		                id: $(this).data("id")
		            },
		            function(response) {
		            	let data = JSON.parse(response);
		            	if (data.status == "error") {
		            		Swal.fire({
								title: "Грешка!",
								text: data.message,
								icon: "error",
								confirmButtonColor: "#a380c9"
							});
		            	} else if (data.status == "success") {
		            		Swal.fire({
								title: "Готово!",
								text: data.message,
								icon: "success",
								confirmButtonColor: "#a380c9"
							});
							showOrders();
		            	}
		            }
	            );
	        }
	    });
	});
});