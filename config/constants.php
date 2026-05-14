<?php
	return [
		//User Role Ids
		'ROLE_TYPE_SUPERADMIN_ID' => 1,
		'ROLE_TYPE_USER_ID' => 2,

		//Directories Path
		'USERS_UPLOADS_PATH' => '/uploads/users/',
		'SETTING_IMAGE_URL' => 'public/uploads/setting/',
		'SETTING_IMAGE_URL_GET' => 'storage/uploads/setting/',
		'AWS_ZIP_URL' => 'public/uploads/aws',

		// Defaults
		'NO_IMAGE_URL' =>'/images/no_image.png',

		// Default Datetiem format
		// 'DATETIME_FORMAT' => 'd M Y, h:i A',
		'DATETIME_FORMAT' => 'M d Y',
		'MYSQL_DATETIME_FORMAT' => '%d %b %Y, %h:%i %p',
		'MYSQL_DATE_FORMAT' => '%d %b %Y',

		// Form error class		
		'ERROR_FORM_GROUP_CLASS' => 'has-error border-left-danger',

		'file_types'=>["video"=>"Video","document"=>"Document"],

		'ONLINE_COURSE_TYPE'=>"online",
		'DOWNLOAD_COURSE_TYPE'=>"download",

		"filter_sort"=>['most_relevant'=>'Most Relevant','most_reviewed'=>'Most Reviewed','highest_rated'=>'Highest Rated','newest'=>'Newest'],

		'COUPON_LIMITATION'=>['one_time'=>'1 time per user','unlimited'=>'Unlimited','expiration_date'=>'Expiration Date'],
			  // for coupons type
	  'COUPONS_TYPE'=>['percentage' => 'Percentage','flat'=>'Flat'],

	];
?>