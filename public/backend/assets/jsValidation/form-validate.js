$().ready(function() {
// validate Customer form on keyup and submit
$("#addCustomerForm").validate({
	rules: {
		name: "required",
		email: {
			required: true,
			email: true
		},
		mobile: {
			required: true,
			minlength: 10,
			maxlength: 10,
			digits: true
		},
		password: {
			required: true,
			minlength: 6
		},
		cpassword: {
			required: true,
			minlength: 6,
			equalTo: "#formValidationPass"
		}
	}
});

$("#editCustomerForm").validate({
	rules: {
		name: "required",
		email: {
			required: true,
			email: true
		},
		mobile: {
			required: true,
			minlength: 10,
			maxlength: 10,
			digits: true
		},
		password: {
			minlength: 6
		},
		cpassword: {
			minlength: 6,
			equalTo: "#formValidationPass"
		}
	}
});

$("#addProductForm").validate({
	rules: {
		"packing_id": "required",
		"name": "required",
		"amount": "required"
	}
});

$("#editTenantForm").validate({
	rules: {
		name: "required",
		contact_no: {
			required: true,
			minlength: 10,
			maxlength: 10,
			digits: true
		},
		Timezone: "required",
		country_id: "required"
	}
});

$("#editBranchfForm").validate({
	rules: {
		name: "required",
		contact_no: {
			required: true,
			minlength: 10,
			maxlength: 10,
			digits: true
		},
		country_id: "required",
		city_id: "required",
		currency_id: "required",
		user_name: "required",
		user_email: {
			required: true,
			email: true
		},
		user_contactno: {
			required: true,
			minlength: 10,
			maxlength: 10,
			digits: true
		}
	}
});

$("#editLicenseForm").validate({
	rules: {
		regsitration_date: "required",
		expiry_date: "required",
		notify_period: "required",
		grace_period: "required",
		amount: "required"
	}
});

$("#orderReportsFilter").validate({
    rules: {
        from_date: {
            required: true,
            date: true
        },
        to_date: {
            required: true,
            date: true,
            //greaterThanEqualTo: "#from_date" // Custom rule to ensure to_date is after from_date
        }
    },
    messages: {
        from_date: {
            required: "Please select a start date.",
            date: "Please enter a valid date format (YYYY-MM-DD)."
        },
        to_date: {
            required: "Please select an end date.",
            date: "Please enter a valid date format (YYYY-MM-DD).",
            greaterThanEqualTo: "End date must be greater than start date."
        }
    }
});

$.validator.addMethod("greaterThanEqualTo", function (value, element, param) {
    var fromDate = $(param).val();
    return fromDate && value >= fromDate;
}, "End date must be after or the same as the start date.");

// $("#DateSearchForm").validate({
// 	rules: {
// 		from_date: {
// 			required: true
// 		},
// 		to_date: {
// 			required: true,
// 			greaterThanEqualTo: "#from_date"
// 		}
// 	},
// });

jQuery.validator.addMethod("greaterThan", 
	function(value, element, params) {

	    if (!/Invalid|NaN/.test(new Date(value))) {
	        return new Date(value) >= new Date($(params).val());
	    }

	    return isNaN(value) && isNaN($(params).val()) 
	        || (Number(value) >= Number($(params).val())); 
	},'Must be greater than Start Date.');
	$("#DateSearchForm").validate({
		rules: {
			from_date: {
				required: true
			},
			to_date: {
				required: true,
				//greaterThan: "#from_date"
			}
		},
	});
});