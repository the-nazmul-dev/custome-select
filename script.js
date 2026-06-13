 function custome_select(config) {

        const cfg = Object.assign({
            wrapperID: "",
            searchID: "",
            clearID: "",
            dropdownID: "",
            selectID: "",
            selectName: "",
            ajaxURL: "",
            type: '',
            data: {},
            onSelect: null
        }, config);

        // ── Elements ──────────────────────────────────────────────────────────
        const $wrapper = $("#" + cfg.wrapperID);
        const $search = $("#" + cfg.searchID);
        const $clear = $("#" + cfg.clearID);
        const $dropdown = $("#" + cfg.dropdownID);
        const $select = $("#" + cfg.selectID);

        // ✅ select এর name dynamically set করো
        $select.attr("name", cfg.selectName);

        // ── State ─────────────────────────────────────────────────────────────
        let page = 1,
            loading = false,
            search = "",
            timer;

        // ── Load ──────────────────────────────────────────────────────────────
        function loadCustomers(reset = false) {
            if (loading) return;
            loading = true;

            const loader = '<div class="cs-loader"><span></span><span></span><span></span></div>';

            if (reset) {
                page = 1;
                $dropdown.html(loader);
            } else {
                $dropdown.append('<div class="cs-loader cs-more-loader"><span></span><span></span><span></span></div>');
            }

            $.ajax({
                url: cfg.ajaxURL,
                method: "POST",
                data: {
                    page,
                    type: cfg.type,
                    search,
                    ...cfg.data

                },
                success: function (res) {
                    if (reset) $dropdown.html("");
                    else $dropdown.find(".cs-more-loader").remove();

                    if (!res.trim() && page === 1) {
                        $dropdown.html('<div class="cs-empty">No Data found</div>');
                    } else {
                        $dropdown.append(res);
                    }

                    loading = false;
                    page++;
                },
                error: function () {
                    $dropdown.html('<div class="cs-empty">Failed to load</div>');
                    loading = false;
                }
            });
        }

        // ── Dropdown open/close ───────────────────────────────────────────────
        function openDropdown() {
            $dropdown.addClass("open");
        }

        function closeDropdown() {
            $dropdown.removeClass("open");
        }

        // ── Select ────────────────────────────────────────────────────────────
        function selectCustomer(id, name) {
            $select.html(`<option value="${id}" selected>${name}</option>`);
            $search.val(name);
            $clear.css("display", "block");
            closeDropdown();

            if (typeof cfg.onSelect === "function") cfg.onSelect(id, name);
        }

        // ── Clear ─────────────────────────────────────────────────────────────
        function clearSelection() {
            search = "";
            $search.val("").focus();
            $select.html("");
            $clear.css("display", "none");
            loadCustomers(true);
            openDropdown();
        }

        // ── Events ────────────────────────────────────────────────────────────
        $search.on("focus", function () {
            openDropdown();
            if ($dropdown.children().length === 0) loadCustomers(true);
        });

        $search.on("keyup", function () {
            search = $(this).val().trim();
            $clear.css("display", search ? "block" : "none");
            clearTimeout(timer);
            timer = setTimeout(() => {
                loadCustomers(true);
                openDropdown();
            }, 300);
        });
 
        $clear.on("click", clearSelection);

        $dropdown.on("scroll", function () {
            if (this.scrollTop + this.clientHeight >= this.scrollHeight - 10) loadCustomers();
        });

        $wrapper.on("click", ".sb-item", function () {
            selectCustomer($(this).data("id"), $(this).text().trim());
        });

        $(document).on("click", function (e) {
            if (!$(e.target).closest("#" + cfg.wrapperID).length) closeDropdown();
        });

        loadCustomers();
    }
 