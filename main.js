$(document).ready(function() {
    var addedCourses = [];
    var totalCredits = 0;

    // --- 1. SEARCH FUNCTION WITH FILTERS ---
    $("#search-btn").click(function() {
        var query = $("#course-search").val().trim().toLowerCase();
        var timeFilter = $("#filter-time").val(); // Morning, Afternoon, Evening
        var formatFilter = $("#filter-format").val(); // Online, In-Person, Hybrid

        $("#search-results").html("<p style='text-align:center;'>Searching...</p>");
        $("#reviews-display").html("<p style='text-align:center;'>Loading reviews...</p>");

        // Fetch Courses
        $.getJSON("get_courses.php", function(courses) {
            $("#search-results").empty();
            let found = 0;

            courses.forEach(function(c) {
                var cName = c.course_name.toLowerCase();
                var cTime = c.time.toLowerCase();

                // Check Filters
                var matchesSearch = query === "" || cName.includes(query);
                var matchesTime = true;
                if (timeFilter === "morning") matchesTime = cTime.includes("am");
                else if (timeFilter === "afternoon") matchesTime = cTime.includes("pm") && !cTime.includes("5:") && !cTime.includes("6:");
                else if (timeFilter === "evening") matchesTime = cTime.includes("5:") || cTime.includes("6:") || cTime.includes("7:");

                var matchesFormat = true;
                if (formatFilter === "online") matchesFormat = cTime.includes("online");
                else if (formatFilter === "in-person") matchesFormat = !cTime.includes("online");

                if (matchesSearch && matchesTime && matchesFormat) {
                    $("#search-results").append(
                        "<div class='course-card' style='display:flex; justify-content:space-between; align-items:center; background:#f8fafc; border:1px solid #dde3ee; border-radius:8px; padding:12px; margin-bottom:8px;'>" +
                        "<div><strong>"+c.course_name+"</strong><br><small>"+c.professor+" | "+c.time+"</small></div>" +
                        "<button class='add-btn' data-name='"+c.course_name+"' style='padding:5px 10px;'>+ Add</button></div>"
                    );
                    found++;
                }
            });
            if (found === 0) $("#search-results").html("<p style='text-align:center;'>No matching courses found.</p>");
        });

        // Fetch Reviews
        $.getJSON("get_reviews.php", { course: query }, function(reviews) {
            $("#reviews-display").empty();
            if (reviews.length === 0) {
                $("#reviews-display").html("<p style='text-align:center;'>No reviews found.</p>");
            } else {
                reviews.forEach(function(r) {
                    $("#reviews-display").append(
                        "<div style='background:#f9f9f9; border-left:4px solid #003DA5; padding:10px; margin-bottom:10px;'>" +
                        "<strong>"+r.course_name+"</strong><br><small>Prof: "+r.professor+" | Rating: "+r.professor_rating+"</small><p style='font-size:13px;'>"+r.comment+"</p></div>"
                    );
                });
            }
        });
    });

    // --- 2. ADD/REMOVE & CREDIT LOGIC ---
    $(document).on("click", ".add-btn", function() {
        var name = $(this).data("name");
        if (addedCourses.includes(name)) return;
        addedCourses.push(name);
        totalCredits += 3;
        updateUI();
        $("#planned-courses").append(
            "<li style='display:flex; justify-content:space-between; background:#fff; border:1px solid #eee; padding:10px; border-radius:6px; margin-bottom:5px;'>" +
            "<span>"+name+"</span><button class='remove-btn' data-name='"+name+"'>Remove</button></li>"
        );
    });

    $(document).on("click", ".remove-btn", function() {
        var name = $(this).data("name");
        addedCourses = addedCourses.filter(item => item !== name);
        totalCredits -= 3;
        updateUI();
        $(this).closest("li").remove();
    });

    function updateUI() {
        $("#credit-count").text(totalCredits);
        if (totalCredits === 0) $("#credit-status").text("No courses added yet");
        else $("#credit-status").text(totalCredits >= 12 ? "Full Time" : "Part Time");
    }

    // --- 3. SUBMIT REVIEW ---
    $("#submit-review-btn").click(function() {
        var reviewData = {
            course: $("#review-course").val(),
            professor: $("#review-professor-name").val(),
            professor_rating: $("#rating-professor").val(),
            workload: $("#rating-workload").val(),
            difficulty: $("#rating-difficulty").val(),
            comment: $("#review-comment").val()
        };
        $.post("submit_reviews.php", reviewData, function() {
            alert("Review submitted!");
            location.reload();
        });
    });
});
