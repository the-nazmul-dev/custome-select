<?php

include "db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custome Select To</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .loader {
            z-index: 999;
        }
        
        #custom-loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(255, 255, 255, 0.6);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(2px);
            flex-direction: column;
        }

        #custom-loader-overlay .loader-spinner {
            width: 64px;
            height: 64px;
            border: 6px solid #e0e0e0;
            border-top: 6px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 18px;
            box-shadow: 0 2px 12px rgba(52, 152, 219, 0.15);
        }

        #custom-loader-overlay .loader-text {
            font-size: 1.2rem;
            color: #222;
            font-weight: 500;
            letter-spacing: 1px;
            text-shadow: 0 1px 6px #fff;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .sb-wrapper {
            position: relative;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .sb-trigger {
            width: 100%;
            background: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 8px 36px 8px 12px;
            font-size: 0.875rem;
            cursor: pointer;
            text-align: left;
            position: relative;
            transition: border-color 0.15s, box-shadow 0.15s, border-radius 0.15s;
            min-height: 40px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .sb-trigger:hover {
            border: 1px solid #d1d5db;
        }

        .sb-trigger.open {
            border: 1px solid #d1d5db;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            border-radius: 8px 8px 0 0;
            border-bottom-color: #d1d5db;
        }

        .sb-placeholder {
            color: #9ca3af;
            pointer-events: none;
        }

        .sb-arrow {
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            transition: transform 0.2s;
            pointer-events: none;
            flex-shrink: 0;
        }

        .sb-trigger.open .sb-arrow {
            transform: translateY(-50%) rotate(180deg);
        }

        .sb-tag {
            color: #6366f1;
            font-size: 0.74rem;
            font-weight: 500;
            padding: 2px 6px 2px 8px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            animation: tagPop 0.15s ease;
        }

        @keyframes tagPop {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .sb-tag-x {
            cursor: pointer;
            opacity: 0.5;
            font-size: 0.85rem;
            line-height: 1;
        }

        .sb-tag-x:hover {
            opacity: 1;
        }

        /* dropdown panel */
        .sb-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            border: 1px solid #d1d5db;
            border-top: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            display: none;
            overflow: hidden;
        }

        .sb-dropdown.open {
            display: block;
            animation: slideDown 0.15s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sb-search-wrap {
            padding: 8px;
            border: 1px solid #d1d5db;
        }

        .sb-search {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 7px 10px;
            font-size: 0.82rem;
            font-family: 'Inter', sans-serif;
            /* color: var(--text-color); */
            outline: none;
            background: #f9fafb;
            transition: border-color 0.15s;
        }

        .sb-search:focus {
            background: #f3f4f6;
        }

        .sb-search::placeholder {
            color: #9ca3af;
        }

        .sb-list {
            max-height: 300px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #c7d2fe transparent;

        }

        .sb-item {
            padding: 9px 12px;
            font-size: 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #374151;
            transition: background 0.1s;
            user-select: none;
        }


        .sb-item:hover:not(.sb-disabled) {
            background: #00000005;
        }



        .sb-item.sb-selected {
            background: #e0e7ff;
            color: #6366f1;
            font-weight: 500;
        }

        .sb-item.sb-selected:hover {
            background: #c7d2fe;
        }

        .sb-item.sb-disabled {
            color: #9ca3af;
            cursor: not-allowed;
        }

        .sb-indicator {
            width: 16px;
            height: 16px;
            border: 1.5px solid #d1d5db;
            border-radius: 4px;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 10px;
            transition: all 0.15s;
            background: #cbd5e1;
        }

        .sb-item.sb-selected .sb-indicator {
            background-color: #6366f1 !important;
            border-color: #6366f1 !important;
        }
        .sb-wrapper.single .sb-indicator {
            border-radius: 50%;
        }

        .sb-wrapper.single .sb-item.sb-selected .sb-indicator::after {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #f9fafb;
            display: block;
        }

        .sb-no-result {
            padding: 14px 12px;
            color: #9ca3af;
            font-size: 0.82rem;
            text-align: center;
        }


        .sb-select-wrapper {
            font-family: 'DM Sans', sans-serif;
            position: relative;
            width: 100%;
        }

        .cs-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .cs-input-wrap {
            position: relative;
        }

        .cs-input-wrap svg.search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #9ca3af;
            pointer-events: none;
            transition: color 0.2s;
        }

        .cs-input-wrap svg.clear-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #9ca3af;
            cursor: pointer;
            display: none;
            transition: color 0.2s;
        }

        .cs-input-wrap svg.clear-icon:hover {
            color: #374151;
        }

        .sb_src {
            width: 100%;
            padding: .5rem .9rem .5rem 2.2rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #374151;
            background: #f9fafb;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .sb_src:focus {
            color: #374151;
            background-color: #f9fafb;
            border-color: #d1d5db;
            outline: 0;
            -webkit-box-shadow: 0 0 1 .25rem rgba(99, 102, 241, .25);
            box-shadow: 0 0 1 .25rem rgba(99, 102, 241, .25);

        }

        .sb_src:focus~svg.search-icon,
        .cs-input-wrap:focus-within svg.search-icon {
            /* color: #6366f1; */
            color: #6366f1;
            background-color: #f9fafb;
            border-color: #d1d5db;
            outline: 0;
            -webkit-box-shadow: 0 0 1 .25rem rgba(99, 102, 241, .25);
            box-shadow: 0 0 1 .25rem rgba(99, 102, 241, .25);

        }

        .sb_dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(0, 0, 0, 0.04);
            max-height: 300px;
            overflow-y: auto;
            z-index: 999;
            display: none;
            animation: dropIn 0.15s ease;
        }

        .sb_dropdown.open {
            display: block;
        }

        @keyframes dropIn {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sb_dropdown::-webkit-scrollbar {
            width: 5px;
        }

        .sb_dropdown::-webkit-scrollbar-track {
            background: #f9fafb;
            border-radius: 0 10px 10px 0;
        }

        .sb_dropdown::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }

        .sb-item {
            padding: 7px 10px;
            font-size: 13.5px;
            color: #374151;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background 0.12s;
            border-bottom: 1px solid #d1d5db;
        }

        .sb-item:last-child {
            border-bottom: none;
        }

        .sb-item:hover,
        .sb-item.active {
            background: #f9fafb;
            color: #374151;
        }

        .sb-item .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #a5b4fc);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            color: #374151;
            flex-shrink: 0;
        }

        .cs-empty {
            padding: 16px 14px;
            text-align: center;
            color: #374151;
            font-size: 13px;
        }

        .cs-loader {
            padding: 12px 14px;
            text-align: center;
        }

        .cs-loader span {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #a5b4fc;
            animation: bounce 0.6s infinite alternate;
        }


        .cs-loader span:nth-child(2) {
            animation-delay: 0.15s;
            margin: 0 4px;
        }

        .cs-loader span:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes bounce {
            from {
                transform: translateY(0);
                opacity: 0.5;
            }

            to {
                transform: translateY(-5px);
                opacity: 1;
            }
        }

        .cs-selected-badge {
            margin-top: 8px;
            display: none;
            align-items: center;
            gap: 8px;
            background: #f5f3ff;
            border: 1px solid #c7d2fe;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 12.5px;
            color: #4338ca;
            font-weight: 500;
        }

        .cs-selected-badge svg {
            width: 14px;
            height: 14px;
            color: #6366f1;
        }
    </style>
</head>

<body>

    <div class="container my-4">

        <h2 class="mb-4">Custom Select with AJAX Search (Demo Select)</h2>
        <div class="row">

            <div class="col-sm-6">
                <div class="sb-select-wrapper" id="customerSelectComponent">
                    <div class="cs-input-wrap">
                        <svg class="search-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        <input type="text" id="customer_search" class="sb_src" placeholder="Search Customer"
                            autocomplete="off">
                        <svg class="clear-icon" id="cs_clear" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </div>
                    <div id="customer_dropdown" class="sb_dropdown"></div>

                    <select id="customerName" hidden></select>
                </div>
            </div>
            <div class="col-sm-6 d-flex gap-2">
                <input type="text" id="age" class="form-control" placeholder="Enter Age">
                <button type="button" class="btn btn-primary" onclick="checkdata()">Submit</button>
            </div>
            <div class="col-lg-12"></div>
                <div id="result"></div>
            </div>
        </div>
    </div>
 
</body>

</html>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="script.js"></script>

<script>
    var customerid  = '';
    $(document).ready(function() {
 
        custome_select({
            wrapperID: "customerSelectComponent",
            searchID: "customer_search",
            clearID: "cs_clear",
            dropdownID: "customer_dropdown",
            selectID: "customerName",
            selectName: "customer_name",
            ajaxURL: "data.php",
            type: 'customer',
            onSelect: function(id, name) {
                console.log("Selected Customer ID:", id);
                console.log("Selected Customer Name:", name);
                 customerid  = id;
            }
        });

        $('#cs_clear').on('click', function() {
            $('#customer_search').val('');
                customerid  = ''; 
                $('#result').html('');
        });


    }); 

 

    function checkdata() {
        let age=$('#age').val() || '';
        $.ajax({
            url: 'checkdata.php',
            type: 'POST',
            dataType: 'json',
            data: {
                id: customerid,
                age: age 
            },
            success: function(response) {
                console.log(response);  
                if (response.status === 'success') {
                    $('#result').html('<div class="alert alert-success">' + response.message.bangla_name + ' - ' + response.message.english_name + ' - ' + age + '</div>');
                } else {
                    $('#result').html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error checking data:", error);
            }
        });
    }
</script> 