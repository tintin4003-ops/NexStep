
function validatePost()
{
    
    var title = document.getElementById("title").value;
    var body = document.getElementById("body").value;

    
    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (title == "") {
        errorBox.innerHTML = "Please enter a title.";
        return false;
    }

    if (title.length < 3) {
        errorBox.innerHTML = "Title must be at least 3 characters.";
        return false;
    }

    if (body == "") {
        errorBox.innerHTML = "Please write a description.";
        return false;
    }

    if (body.length < 10) {
        errorBox.innerHTML = "Description must be at least 10 characters.";
        return false;
    }

    return true;
}



function confirmRegister()
{
    return confirm("Do you want to register for this event?");
}



function confirmCancel()
{
    return confirm("Are you sure you want to cancel this registration?");
}
// AJAX: load the posts that match the search box and the type list
function searchPosts()
{
    var text = document.getElementById("search").value;
    var type = document.getElementById("type").value;
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
        var posts = JSON.parse(this.responseText); 
            if (posts.error) {
                alert(posts.error); 
                    return;
                        }
                        var html = "";
                    for (var i = 0; i < posts.length; i++) {
                     html += '<div class="card col-3">' + posts[i].tag + '<h3><a href="' + posts[i].page + '">' + safe(posts[i].title) + '</a></h3>' + '<p class="gray small">' + safe(posts[i].body) + '</p>' + '<p class="small">By ' + safe(posts[i].author) + '<br>' + posts[i].day + '</p>' + '<a class="btn btn-outline btn-small" href="' + posts[i].page + '">View</a></div> ';
                                    }
                            document.getElementById("posts").innerHTML = html || "No posts found.";
                        }
    };
    xhttp.open("GET", "../controllers/ajax.php?action=posts&q=" + encodeURIComponent(text) + "&type=" + encodeURIComponent(type), true);
    xhttp.send();
}
// The same job as htmlspecialchars() in PHP
function safe(text)
{
 var div = document.createElement("div");
 div.textContent = text;
 return div.innerHTML;
}
