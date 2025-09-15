<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Notes</title>
    <link rel="stylesheet" type="text/css" href="notes.css">
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const addNoteButton = document.querySelector(".add-note");
            const notesContainer = document.querySelector(".container");
            const archiveLink = document.querySelector(".archie"); // Sidebar "Archives" link
            const allNotesLink = document.querySelector(".noti"); // Sidebar "All Notes" link

            // Function to create a new note
            function addNote() {
                const newNote = document.createElement("div");
                newNote.classList.add("first-box");
                const currentDate = new Date().toLocaleString(); // Get current date and time

                newNote.innerHTML = `
                    <div class="fnote">
                        <h3 contenteditable="true">New Note</h3>
                        <span class="dots">...</span>
                        <textarea class="note-content">New note content goes here.</textarea>
                        <p class="note-date">Created on: ${currentDate}</p>
                        <div class="note-options">
                            <button class="delete-btn">Delete</button>
                            <button class="archive-btn">Archive</button>
                        </div>
                    </div>
                `;
                notesContainer.appendChild(newNote);

                // Handle "..." click to toggle options visibility
                const dots = newNote.querySelector(".dots");
                const optionsMenu = newNote.querySelector(".note-options");

                dots.addEventListener("click", function () {
                    optionsMenu.classList.toggle("show");
                });

                // Add event listeners to delete and archive buttons for new note
                const deleteButton = newNote.querySelector(".delete-btn");
                const archiveButton = newNote.querySelector(".archive-btn");

                deleteButton.addEventListener("click", function() {
                    newNote.remove(); // Remove the note from the DOM
                });

                archiveButton.addEventListener("click", function() {
                    newNote.classList.toggle("archived"); // Toggle "archived" class to style the archived note
                });

                // Make the note content editable
                const noteContent = newNote.querySelector(".note-content");

                noteContent.addEventListener("input", function () {
                    noteContent.setAttribute("data-changed", "true"); // Mark as changed
                });
            }

            // Event listener for the + button to add a new note
            addNoteButton.addEventListener("click", addNote);

            // Add Delete and Archive functionality to the initial note (Notes 1)
            const initialNote = document.querySelector(".first-box"); // The first note (Notes 1)

            if (initialNote) {
                const deleteButton = initialNote.querySelector(".delete-btn");
                const archiveButton = initialNote.querySelector(".archive-btn");

                deleteButton.addEventListener("click", function() {
                    initialNote.remove(); // Remove the note from the DOM
                });

                archiveButton.addEventListener("click", function() {
                    initialNote.classList.toggle("archived"); // Toggle "archived" class to style the archived note
                });

                // Make the note content editable
                const noteContent = initialNote.querySelector(".note-content");

                noteContent.addEventListener("input", function () {
                    noteContent.setAttribute("data-changed", "true"); // Mark as changed
                });

                // Handle "..." click to toggle options visibility for initial note
                const dots = initialNote.querySelector(".dots");
                const optionsMenu = initialNote.querySelector(".note-options");

                dots.addEventListener("click", function () {
                    optionsMenu.classList.toggle("show");
                });
            }

            // Show only archived notes when clicking "Archives"
            archiveLink.addEventListener("click", function() {
                const allNotes = document.querySelectorAll(".first-box");
                allNotes.forEach(note => {
                    if (!note.classList.contains("archived")) {
                        note.style.display = "none"; // Hide non-archived notes
                    } else {
                        note.style.display = "block"; // Show archived notes
                    }
                });
            });

            // Show all notes when clicking "All Notes"
            allNotesLink.addEventListener("click", function() {
                const allNotes = document.querySelectorAll(".first-box");
                allNotes.forEach(note => {
                    note.style.display = "block"; // Show all notes
                });
            });
        });
    </script>
    <style>
        /* Style for showing the options menu */
        .note-options {
            display: none; /* Hidden by default */
            margin-top: 10px;
            position: absolute;
            top: 30px; /* Adjust the vertical position as per your need */
            right: 10px; /* Align the options menu near the dots */
        }

        .note-options.show {
            display: block; /* Show when "..." is clicked */
        }

        /* Style for archived notes */
        .archived {
            background-color: #f0f0f0; /* Light gray background */
            opacity: 0.5; /* Faded look for archived notes */
            text-decoration: line-through; /* Optional: Add strikethrough effect */
        }

        /* Styling for the "..." dots */
        .dots {
            cursor: pointer;
            padding: 0 5px;
            position: absolute;
            top: 0; /* Align the dots with the title */
            right: 10px; /* Align to the right side of the note */
            user-select: none; /* Disable text selection on dots */
        }

        .fnote {
            position: relative; /* Ensure options are positioned relative to the note */
            padding: 15px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin: 15px 0;
        }

        .note-options button {
            padding: 5px 10px;
            margin: 5px 0;
            cursor: pointer;
            border: none;
            border-radius: 3px;
        }

        /* Button styles */
        .delete-btn {
            background-color: red;
            color: white;
        }

        .archive-btn {
            background-color: orange;
            color: white;
        }

        .delete-btn:hover, .archive-btn:hover {
            opacity: 0.8; /* Slight hover effect */
        }

        /* Styling for the note date */
        .note-date {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }

        .delete-btn {
            background-color: red;
        }

        .archive-btn {
            background-color: orange;
        }

        /* Editable note content */
        .note-content {
            padding: 10px;
            width: 150px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 10px;
            min-height: 100px;
            resize: vertical;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <header>
        <div class="upper">
            <img src="images/allnotes.png" class="allnotes">
            <input type="text" class="search" placeholder="Search"> 
            <section>
                <button class="add-note">+</button>
                <h4><span>Add Notes</span></h4>
            </section>
        </div>
    </header>
    <aside class="wrapper">
            <h1>Note<span>It<span>!</h1> 
              <div class="ww">
        <div class="noti">
                 <img src="images/icons8-spiral-bound-booklet-80.png" class="nott">
                 <nav>
                 <h4>All Notes</h4>
                </div>
                <div class="favo">
                    <img src="images/icons8-favorite-30.png" class="favorite">
                    <nav>
                    <h4>Favorite</h4>
                    </div>
                    <div class="archie">
                        <img src="images/icons8-archive-50.png" class="archive">
                        <nav>
                            <h4>Archives</h4>
                        </nav>
                    </div>
                    <div class="log">
                        <img src="images/icons8-shutdown-32.png" class="logout">
                          <li><a href="signin.php"><h4>Logout</h4></a></li>
                    </div>
                </div>
                 <img src="images/profile-pic.jpg" class="profile-pic">
                <div class="text">
                 <p>Hi GWAPOS<br><span>Welcome back.</p>
                  <div>
           </div>
     </aside>
     <div></div>
    <div class="container">
        <!-- First Note: "Notes 1" -->
        <div class="first-box">
            <div class="fnote">
                <h3 contenteditable="true">Notes 1</h3>
                <span class="dots">...</span>
                <textarea class="note-content">This is sample notes printed  here.</textarea>
                <p class="note-date">Created on: 03/25/2025 10:30 AM</p> <!-- Example date -->
                <div class="note-options">
                    <button class="delete-btn">Delete</button>
                    <button class="archive-btn">Archive</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<style>
  *{
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body{
    width: 100%;
    height: auto;
    background-image: linear-gradient(to top,#00c098, white);

    background-repeat: no-repeat;
    background-attachment: fixed;
}
.upper{
    margin: 20px 300px;
    display: flex;
    justify-content: space-between;   
}
.allnotes{
    height: 40px;
    left: 0px;
}
.search{
    padding: 5px ;
    width: 250px;
    border-radius: 10px;
    border-style: ridge;
    border-width: 1px;
    outline: none;
    position: relative;
    left: -100px;
}
.add-note{
    height: 30px;
    position: absolute;
    right: 400px;
    top: 25px;
    width: 30px;
    border-radius: 50px;
    border-style: ridge;
    border-width: 1px;
    outline: none;
}
  h4 span{ 
    position: absolute;
    right: 450px;
    margin-top: 5px;  
    font-size: 20px;
}
aside.wrapper{
    background-color:rgb(10, 236, 191);
    color: rgb(248, 243, 243);
    width: 250px;
    text-align: center;
    top: 0;
    position: absolute;
    height:1000px;
}
h1 span{
    color: white;
}
h1{
 font-style: bold;
font-weight: 900;
 font-size: 30px;
 color: black;
}
h1 span span{
    font-size: 40px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    width: 3px;  
} 
.noti{
     margin-top: 50px;
     position: relative;
     background-color:  #00c098;
     border-radius: 0px;
     outline: none;
     border:  #00c098;
     height: 45px;
    bottom: 9px;
}
.nott{
    height: 30px;
    position: absolute;
    left: 50px; 
    top: 5px;
}
.wrapper h4{
    position: relative;
    top: 10px;
    color: black;
}
.noti:hover{
    background-color: #00997a;   
}
nav h4:hover{
    color: white;
}
.favo{
    margin-top: 50px;
    position: relative;
    background-color:  #00c098;
    border-radius: 0px;
    outline: none;
    border:  #00c098;
    height: 45px;
    top: 0px;
    margin-top: 0px;
}
.favorite{
   height: 30px;
   position: absolute;
   left: 50px; 
   top: 5px;
}
.favo:hover{
   background-color: #00997a; 
}
.archie{
    position: relative;
    background-color:  #00c098;
    border-radius: 0px;
    outline: none;
    border:  #00c098;
    height: 45px;
    top: 10px;
   
}
.archive{
   height: 30px;
   position: absolute;
   left: 50px; 
   top: 5px;
}
.archie:hover{
   background-color: #00997a; 
}
.log{
    position: relative;
    background-color:  #00c098;
    border-radius: 0px;
    outline: none;
    border:  #00c098;
    height: 45px;
    top: 20px;
    text-decoration: none;  
}
.logout{
   height: 30px;
   position: absolute;
   left: 50px; 
   top: 3px;
}
.log h4{
    position: relative;
    margin-bottom: 25px;
}
.log:hover{
   background-color: #00997a; 
   text-decoration: none;
   box-sizing: border-box;
}
.log h4:hover{
    color: white;

 }
a{
    text-decoration: none;
    position: absolute;
    bottom: 6px;
    right: 100px;
    color: black;
}
a:hover{
    color: white;
}
.profile-pic{
   height:70px;
    width: 70px;
    border-radius: 50px;
    position: absolute;
    top: 900px;
    right: 160px;

}
.wrapper p{
    color: black;
    margin-top: 630px;
    margin-left: 100px;
    font-size: 15px;   
    font-weight: 800;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.wrapper p span{
    font-size: 13px;
    font-weight: 700;
}
.container{
margin-top: 0px;
float: left;
margin-left: 280px;
display: grid;
gap: 20px;
grid-template-columns: repeat(4, 200px);
}
.first-box{
    width: 200px;
    height: 200px;
    background: white;
    border-style: ridge;
    border-width: 2px;
    text-align: center;
    border-radius: 10px;
    margin-bottom: 20px;
}
.fnote{
    margin-top: 10px;
    font-size: 13px;
}
 h3 span{
 margin-left: 100px;
 bottom: 20px;
}
p{
margin-top: 20px;
font-size: 12px;
text-align: left;
margin-left: 15px;
font-family: Arial, sans-serif;
}
.f-footer{
    margin-left: 90px;
    margin-top: 50px;
    color: gray;
    font-size: 15px;   
}
.f-footer a{
    padding: 0px 10px;
    background-color: #ff9900;
    border-radius: 50px;
    position: relative;
    bottom: 20px;
    right: 120px;
}

@media (max-width:750px){
    aside.wrapper{
        width: 200px;
        text-align: center;
        position: absolute;
        height:1000px;
    }
    h1{
     font-style: bold;
    font-weight: 900;
     font-size: 20px;
    }
    h1 span span{
        font-size: 25px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        width: 3px;  
    } 
    .add-note{
        height: 20px;
        position: absolute;
        right: 105px;
        width: 20px;
    }
h4 span{ 
  position: absolute;
  right: 20px;
  margin-top: 0px;  
}
    .noti{
        margin-top: 50px;
        position: relative;
        font-size: 12px;
   }
   .nott{
       height: 30px;
       position: absolute;
       left: -1px; 
       top: 5px;
   }
    .favo{
        top: 5px;
        height: 45px;
        font-size: 12px;
    }
    .favorite{
       height: 30px;
       position: absolute;
       left: -1px; 
       top: 5px;
    }
    .archie{
        position: relative;
        height: 45px;
        top: 20px;
        font-size: 12px;  
    }
    .archive{
       height: 30px;
       position: absolute;
       left: -1px; 
       top: 5px;
    }
    .log{
        position: relative;
        height: 45px;
        top: 35px;
        font-size: 12px;
    }
    .logout{
       height: 30px;
       position: absolute;
       left: 1px; 
       top: 5px;
    
    }
    a{
        position: absolute;
         margin-top: -265px;
         right: 100px;
    }
     .log h4{
        position: relative;
        margin-top: 20px;
        margin-right: 70px;
        }
    .log h4:hover{
        color: white;
    
     }
    .profile-pic{
        height:40px;
         width: 40px;
         border-radius: 50px;
         position: absolute;
         top: 900px;
         right: 150px;
     }
     .allnotes{
        height: 30px;
        position: absolute;
        margin-left: 100px;
    }
     .wrapper p{
        margin-top: 640px;
        margin-left: 70px;
        font-size: 12px;
     }
     .wrapper a{
            top: 250px;
            right:10px;
        }
        .upper h4 span{
            font-size: 15px;
            margin-right: -5px;
        }
        .search{
            height: 10px;
            border-radius: 5px;
            width: 150px;
           position: relative;
            left: 140px; 
        }
    .allnotes{
        height: 20px;
       position: absolute;
       left: 110px;
    }
    .add-note{
      right: 100px;
      top: 20px;
    }
    .container{
        margin-top: 0px;
        float: left;
        margin-left:210px;
        gap: 30px;
        grid-template-columns: repeat(4, 100px);
        
        }
        .first-box{
            width: 120px;
            height: 150px;
            border-radius: 10px;
        }
        .fnote{
            margin-top: 10px;
            font-size: 10px;
        }
         h3 span{
         margin-left:45px;
         bottom: 20px;
        }
        .fnote p span{
            margin-left:25px;
            bottom: 20px;
           }
        p{
        margin-top: 0px;
        font-size: 10px;
        text-align: left;
        margin-left: 5px;
        font-family: Arial, sans-serif;
        }
        .f-footer{
            margin-left: 10px;
            margin-top: 50px;
            font-size: 5px;   
        }
        .f-footer a{
            padding: 0px 5px;
            background-color: #ff9900;
            border-radius: 50px;
            bottom: 10px;
            left: -45px;
            position: relative;
        
        }
    }  
</style>