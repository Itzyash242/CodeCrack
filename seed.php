<?php
require_once __DIR__ . '/db.php';

$dataJson = <<<'CCJSON'
{
  "courses": [
    {
      "id": 1,
      "title": "HTML & CSS Foundations",
      "level": "Beginner",
      "duration": "4 weeks",
      "description": "Build responsive, accessible pages from a blank file.",
      "overview": "Start from an empty file and finish with a fully responsive, accessible multi-page website. You will learn semantic HTML, the CSS box model, Flexbox, Grid and mobile-first design, and you will publish your work online."
    },
    {
      "id": 2,
      "title": "JavaScript Essentials",
      "level": "Beginner",
      "duration": "6 weeks",
      "description": "Variables, functions, the DOM and real browser projects.",
      "overview": "Learn the language of the browser. You will practice variables, functions, arrays, objects, DOM events and fetch requests while building a to-do app, a quiz and a small weather widget."
    },
    {
      "id": 3,
      "title": "PHP & MySQL Web Development",
      "level": "Intermediate",
      "duration": "8 weeks",
      "description": "Authentication, CRUD and secure database-driven sites.",
      "overview": "Build a complete database-driven website the way professionals do: prepared statements, password hashing, sessions, CSRF protection, role-based access and a clean project structure."
    },
    {
      "id": 4,
      "title": "Python for Beginners",
      "level": "Beginner",
      "duration": "5 weeks",
      "description": "Write scripts and small tools with clean, readable code.",
      "overview": "Learn Python by automating real tasks. You will work with files, functions, modules and APIs, and finish with a command-line tool you can show in your portfolio."
    },
    {
      "id": 5,
      "title": "React Fundamentals",
      "level": "Intermediate",
      "duration": "6 weeks",
      "description": "Components, state and routing for modern front ends.",
      "overview": "Understand how modern interfaces are built. You will create reusable components, manage state and side effects, handle forms and routing, and consume a REST API."
    },
    {
      "id": 6,
      "title": "Git & GitHub Workflow",
      "level": "Beginner",
      "duration": "2 weeks",
      "description": "Branches, pull requests and working in a team.",
      "overview": "Learn the version control workflow used by every development team: commits, branches, merge conflicts, pull requests, code review and a professional GitHub profile."
    },
    {
      "id": 7,
      "title": "SQL & Database Design",
      "level": "Intermediate",
      "duration": "4 weeks",
      "description": "Keys, joins, CTEs and window functions in MySQL and SQLite.",
      "overview": "Design relational schemas and query them confidently. You will practise primary and foreign keys, joins, Common Table Expressions and window functions on the same kind of data used in real dashboards."
    },
    {
      "id": 8,
      "title": "C Programming",
      "level": "Beginner",
      "duration": "5 weeks",
      "description": "Types, functions, pointers, structs and dynamic memory in C.",
      "overview": "Learn how programs work close to the machine. You will write C with functions, arrays, pointers, strings, structs, dynamic memory and file handling."
    },
    {
      "id": 9,
      "title": "Java & OOP",
      "level": "Beginner",
      "duration": "5 weeks",
      "description": "Classes, inheritance, interfaces and exceptions in Java.",
      "overview": "Learn the four pillars of object-oriented programming through Java. You will build classes, extend them, program to interfaces and handle errors safely."
    },
    {
      "id": 10,
      "title": "Data Structures & Algorithms",
      "level": "Intermediate",
      "duration": "6 weeks",
      "description": "Big-O, stacks, queues, sorting and searching.",
      "overview": "Build the problem-solving foundation interviewers test. You will measure efficiency with Big-O, use stacks and queues, and implement sorting and binary search in Python."
    },
    {
      "id": 11,
      "title": "Data Analysis with Pandas & Plotly",
      "level": "Intermediate",
      "duration": "4 weeks",
      "description": "Load, clean, group and visualise data in Python.",
      "overview": "Turn raw tables into answers. You will load data into Pandas, clean it, group and summarise it, and build interactive Plotly charts, the same skills behind a stock analysis dashboard."
    },
    {
      "id": 12,
      "title": "Networking & IT Support",
      "level": "Beginner",
      "duration": "3 weeks",
      "description": "TCP/IP, DNS, DHCP, LAN/WAN and structured troubleshooting.",
      "overview": "Understand how devices talk and how to fix them when they do not. You will learn IP addressing, DNS, DHCP, LAN and WAN, and a repeatable method for hardware and software troubleshooting."
    },
    {
      "id": 13,
      "title": "Manual Testing & QA",
      "level": "Beginner",
      "duration": "3 weeks",
      "description": "Test cases, bug reports, triage and regression checks.",
      "overview": "Learn how testers think. You will write test cases, report bugs so developers can reproduce them, triage by severity and plan regression checks."
    },
    {
      "id": 14,
      "title": "C++ Programming",
      "level": "Beginner",
      "duration": "5 weeks",
      "description": "From C to C++: classes, inheritance, virtual functions and the STL.",
      "overview": "Move from C to modern C++. You will use references and streams, build classes with constructors and destructors, use inheritance and virtual functions, and work with STL containers."
    }
  ],
  "lessons": [
    {
      "id": 1,
      "course_id": 1,
      "position": 1,
      "title": "How the web works and your first page",
      "minutes": 30,
      "summary": "Understand requests and responses, then build and open your first HTML page.",
      "content": {
        "objectives": [
          "Explain what happens when you open a website",
          "Create a valid HTML5 file",
          "Use headings, paragraphs, links and images"
        ],
        "steps": [
          {
            "title": "How a page reaches your screen",
            "text": "When you type an address, your browser sends a request to a server. The server replies with HTML, CSS and JavaScript files, and the browser turns them into the page you see. HTML describes the structure, CSS the look, JavaScript the behaviour.",
            "code": null
          },
          {
            "title": "Create the project folder",
            "text": "Make a folder named my-first-site and open it in VS Code. Create a file called index.html inside it. The name index.html is special: servers show it by default.",
            "code": null
          },
          {
            "title": "Write the page skeleton",
            "text": "Every HTML5 page starts with the same skeleton. Type it by hand once instead of pasting it, so you remember it.",
            "code": "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"utf-8\">\n  <title>My First Page</title>\n</head>\n<body>\n  <h1>Hello, web!</h1>\n  <p>This is my first page.</p>\n  <a href=\"https://developer.mozilla.org\">Learn more on MDN</a>\n</body>\n</html>"
          },
          {
            "title": "Open it in the browser",
            "text": "Double-click index.html or use the Live Server extension. Change the text, save, and refresh to see the change. This edit-save-refresh loop is the core of front-end work.",
            "code": null
          }
        ],
        "practice": "Add a second heading, an unordered list of three hobbies, and an image with a meaningful alt attribute. Save and refresh to confirm everything shows.",
        "quiz": {
          "q": "Which part of a page describes its structure?",
          "options": [
            "CSS",
            "HTML",
            "JavaScript",
            "The server"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 2,
      "course_id": 1,
      "position": 2,
      "title": "Semantic HTML and accessibility",
      "minutes": 40,
      "summary": "Use semantic elements so pages are clear for people, search engines and screen readers.",
      "content": {
        "objectives": [
          "Choose the right semantic element",
          "Keep a correct heading hierarchy",
          "Write accessible images and forms"
        ],
        "steps": [
          {
            "title": "Why semantics matter",
            "text": "A div says nothing about its content. Elements such as header, nav, main, article and footer tell browsers, search engines and screen readers what each part is.",
            "code": null
          },
          {
            "title": "Structure a page",
            "text": "Replace generic wrappers with semantic ones. Use one main per page and one h1 per page.",
            "code": "<header>\n  <nav><a href=\"/\">Home</a> <a href=\"/about\">About</a></nav>\n</header>\n<main>\n  <article>\n    <h1>Article title</h1>\n    <p>Introduction...</p>\n  </article>\n</main>\n<footer><p>&copy; 2026 My Site</p></footer>"
          },
          {
            "title": "Heading order",
            "text": "Headings form an outline: h1, then h2 for sections, h3 for sub-sections. Never skip levels just to get a smaller font; use CSS for size.",
            "code": null
          },
          {
            "title": "Accessible images and forms",
            "text": "Every informative image needs an alt text that describes it. Every form field needs a label connected with for and id.",
            "code": "<img src=\"team.jpg\" alt=\"Three developers reviewing code\">\n<label for=\"email\">Email</label>\n<input id=\"email\" type=\"email\" name=\"email\" required>"
          }
        ],
        "practice": "Take the page from the previous lesson and rebuild it with header, nav, main and footer. Add a contact form with labelled name and email fields.",
        "quiz": {
          "q": "Which element should appear only once per page and hold its main content?",
          "options": [
            "<section>",
            "<div>",
            "<main>",
            "<aside>"
          ],
          "answer": 2
        }
      }
    },
    {
      "id": 3,
      "course_id": 1,
      "position": 3,
      "title": "CSS selectors and the box model",
      "minutes": 45,
      "summary": "Link a stylesheet, target elements with selectors and control spacing with the box model.",
      "content": {
        "objectives": [
          "Link an external stylesheet",
          "Use element, class and id selectors",
          "Explain margin, border and padding"
        ],
        "steps": [
          {
            "title": "Link a stylesheet",
            "text": "Create style.css next to index.html and link it inside the head. Keeping CSS in its own file makes every page share the same look.",
            "code": "<link rel=\"stylesheet\" href=\"style.css\">"
          },
          {
            "title": "Selectors",
            "text": "A selector chooses elements; the declarations inside braces style them. Prefer classes for reusable styles.",
            "code": "body { font-family: system-ui, sans-serif; color: #222; }\n.card { background: #fff; border: 1px solid #ddd; }\n#hero { text-align: center; }\na:hover { text-decoration: underline; }"
          },
          {
            "title": "The box model",
            "text": "Every element is a box: content, then padding, then border, then margin. Set box-sizing: border-box so width includes padding and border, which keeps layouts predictable.",
            "code": "*, *::before, *::after { box-sizing: border-box; }\n.card { padding: 16px; margin: 0 0 24px; border-radius: 8px; }"
          },
          {
            "title": "Inspect with DevTools",
            "text": "Right-click any element and choose Inspect. The Styles and box-model panels show exactly which rules apply, and you can edit them live to experiment.",
            "code": null
          }
        ],
        "practice": "Style your page: a readable font, a colour palette using three colours, a .card class with padding, border and radius, and a hover effect on links.",
        "quiz": {
          "q": "Which property adds space INSIDE an element's border?",
          "options": [
            "margin",
            "padding",
            "gap",
            "outline"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 4,
      "course_id": 1,
      "position": 4,
      "title": "Flexbox and Grid layouts",
      "minutes": 60,
      "summary": "Build one-dimensional layouts with Flexbox and two-dimensional layouts with Grid.",
      "content": {
        "objectives": [
          "Align items with Flexbox",
          "Create a responsive card grid",
          "Choose between Flexbox and Grid"
        ],
        "steps": [
          {
            "title": "Flexbox for one direction",
            "text": "Set display: flex on a container and its children line up in a row. justify-content spreads them along the row and align-items aligns them across it.",
            "code": ".nav { display: flex; justify-content: space-between; align-items: center; gap: 16px; }"
          },
          {
            "title": "Wrapping flex items",
            "text": "Add flex-wrap so items move to the next line when space runs out, and flex to control growth.",
            "code": ".tags { display: flex; flex-wrap: wrap; gap: 8px; }\n.main { flex: 1; }"
          },
          {
            "title": "Grid for rows and columns",
            "text": "Grid lays out items in both directions at once. This single rule creates a responsive card layout with no media query.",
            "code": ".cards {\n  display: grid;\n  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));\n  gap: 20px;\n}"
          },
          {
            "title": "Which one to use",
            "text": "Use Flexbox for a row or column of items such as a navbar. Use Grid when you need rows and columns together, such as a page layout or a card gallery. They work well together.",
            "code": null
          }
        ],
        "practice": "Build a navbar with Flexbox and a gallery of six cards with Grid. Resize the window and confirm the cards re-flow without breaking.",
        "quiz": {
          "q": "Which declaration creates a grid container?",
          "options": [
            "display: grid",
            "position: grid",
            "layout: grid",
            "grid: container"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 5,
      "course_id": 1,
      "position": 5,
      "title": "Responsive design and publishing",
      "minutes": 50,
      "summary": "Make the layout mobile-first with media queries, then publish it for free.",
      "content": {
        "objectives": [
          "Add the viewport meta tag",
          "Write mobile-first media queries",
          "Publish a site with GitHub Pages"
        ],
        "steps": [
          {
            "title": "Viewport meta tag",
            "text": "Without this tag phones render the page at desktop width and shrink it. Add it to every page.",
            "code": "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">"
          },
          {
            "title": "Mobile-first CSS",
            "text": "Write the small-screen styles first, then add rules for wider screens with min-width media queries.",
            "code": ".layout { display: grid; gap: 16px; }\n@media (min-width: 768px) {\n  .layout { grid-template-columns: 2fr 1fr; }\n}"
          },
          {
            "title": "Flexible images",
            "text": "Make images shrink with their container so they never overflow.",
            "code": "img { max-width: 100%; height: auto; }"
          },
          {
            "title": "Publish on GitHub Pages",
            "text": "Create a GitHub repository, upload your files, then open Settings, Pages, and choose the main branch as the source. After a minute your site is live at username.github.io/repository-name. Put the link in your portfolio.",
            "code": null
          }
        ],
        "practice": "Make your site look good at 360px, 768px and 1280px wide. Publish it and keep the live URL for your portfolio.",
        "quiz": {
          "q": "What does 'mobile-first' mean?",
          "options": [
            "Design only for phones",
            "Write small-screen styles first, then enhance for larger screens",
            "Hide content on desktop",
            "Use only images"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 6,
      "course_id": 2,
      "position": 1,
      "title": "Variables, types and operators",
      "minutes": 35,
      "summary": "Store data in variables, understand the basic types and use operators.",
      "content": {
        "objectives": [
          "Declare variables with let and const",
          "Recognise string, number, boolean, null and undefined",
          "Use arithmetic, comparison and logical operators"
        ],
        "steps": [
          {
            "title": "Run JavaScript",
            "text": "Open the browser DevTools console (F12) or create index.html with a script tag. console.log prints values so you can see what your code does.",
            "code": "console.log(\"Hello from JavaScript\");"
          },
          {
            "title": "let and const",
            "text": "Use const by default. Switch to let only when the value must change. Avoid var in new code.",
            "code": "const course = \"JavaScript\";\nlet lessonsDone = 0;\nlessonsDone = lessonsDone + 1;"
          },
          {
            "title": "Types",
            "text": "The main types are string, number, boolean, null and undefined. typeof tells you which one a value is.",
            "code": "typeof \"hi\";   // \"string\"\ntypeof 42;     // \"number\"\ntypeof true;   // \"boolean\""
          },
          {
            "title": "Operators",
            "text": "Use === for comparison, because it does not convert types. Combine conditions with && (and), || (or) and ! (not). Template literals insert values into text.",
            "code": "const age = 20;\nconsole.log(age >= 18 && age < 65);   // true\nconsole.log(`You are ${age} years old`);"
          }
        ],
        "practice": "Write a script that stores your name, birth year and city in variables and prints a sentence about you using a template literal.",
        "quiz": {
          "q": "Which keyword declares a variable that cannot be reassigned?",
          "options": [
            "let",
            "var",
            "const",
            "static"
          ],
          "answer": 2
        }
      }
    },
    {
      "id": 7,
      "course_id": 2,
      "position": 2,
      "title": "Functions and control flow",
      "minutes": 45,
      "summary": "Write reusable functions and control the flow of a program with conditions and loops.",
      "content": {
        "objectives": [
          "Declare functions and arrow functions",
          "Branch with if/else",
          "Repeat work with loops"
        ],
        "steps": [
          {
            "title": "Functions",
            "text": "A function packages logic you can reuse. It takes parameters and returns a result.",
            "code": "function add(a, b) {\n  return a + b;\n}\nconst double = (n) => n * 2;\nconsole.log(add(2, 3), double(4));"
          },
          {
            "title": "Conditions",
            "text": "if, else if and else choose which code runs.",
            "code": "function grade(score) {\n  if (score >= 75) return \"Distinction\";\n  if (score >= 40) return \"Pass\";\n  return \"Try again\";\n}"
          },
          {
            "title": "Loops",
            "text": "Use a for loop when you know how many times to repeat, and for...of to walk through a list.",
            "code": "for (let i = 1; i <= 3; i++) {\n  console.log(\"Round\", i);\n}\nfor (const name of [\"Asha\", \"Ravi\"]) {\n  console.log(name);\n}"
          },
          {
            "title": "Keep functions small",
            "text": "A good function does one job and has a clear name such as calculateTotal. Small functions are easier to test and reuse.",
            "code": null
          }
        ],
        "practice": "Write isEven(n) and a loop that prints every even number from 1 to 20 using it.",
        "quiz": {
          "q": "What does a function return if it has no return statement?",
          "options": [
            "0",
            "null",
            "undefined",
            "An error"
          ],
          "answer": 2
        }
      }
    },
    {
      "id": 8,
      "course_id": 2,
      "position": 3,
      "title": "Arrays, objects and array methods",
      "minutes": 50,
      "summary": "Model data with arrays and objects, and transform it with map, filter and reduce.",
      "content": {
        "objectives": [
          "Create and update arrays and objects",
          "Use map, filter and reduce",
          "Destructure values"
        ],
        "steps": [
          {
            "title": "Arrays and objects",
            "text": "Arrays are ordered lists; objects group named properties.",
            "code": "const scores = [72, 91, 55];\nconst student = { name: \"Asha\", city: \"Vadodara\", scores };\nscores.push(88);\nconsole.log(student.name, scores.length);"
          },
          {
            "title": "map and filter",
            "text": "map builds a new array by transforming each item. filter keeps only the items that pass a test. Neither changes the original array.",
            "code": "const doubled = scores.map(s => s * 2);\nconst passed = scores.filter(s => s >= 60);"
          },
          {
            "title": "reduce",
            "text": "reduce combines all items into one value, such as a total.",
            "code": "const total = scores.reduce((sum, s) => sum + s, 0);\nconst average = total / scores.length;"
          },
          {
            "title": "Destructuring",
            "text": "Pull values out of objects and arrays in one line.",
            "code": "const { name, city } = student;\nconst [first, second] = scores;"
          }
        ],
        "practice": "Given an array of product objects with name and price, print the names of products under 500 and the total price of all products.",
        "quiz": {
          "q": "Which method returns a NEW array with only matching items?",
          "options": [
            "map",
            "filter",
            "forEach",
            "push"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 9,
      "course_id": 2,
      "position": 4,
      "title": "The DOM and events",
      "minutes": 55,
      "summary": "Select elements, change the page and react to clicks and typing.",
      "content": {
        "objectives": [
          "Select elements with querySelector",
          "Change text, classes and styles",
          "Handle events"
        ],
        "steps": [
          {
            "title": "The DOM",
            "text": "The browser turns your HTML into a tree of objects called the DOM. JavaScript can read and change that tree, which updates the page instantly.",
            "code": null
          },
          {
            "title": "Select and change",
            "text": "Use querySelector to find an element, then change its text or classes.",
            "code": "const title = document.querySelector(\"h1\");\ntitle.textContent = \"Updated by JavaScript\";\ntitle.classList.add(\"highlight\");"
          },
          {
            "title": "Listen for events",
            "text": "addEventListener runs a function when something happens, such as a click or a key press.",
            "code": "const btn = document.querySelector(\"#add\");\nbtn.addEventListener(\"click\", () => {\n  const li = document.createElement(\"li\");\n  li.textContent = \"New item\";\n  document.querySelector(\"ul\").append(li);\n});"
          },
          {
            "title": "Read form input",
            "text": "Prevent the default form submit, then read the value from the input.",
            "code": "form.addEventListener(\"submit\", (e) => {\n  e.preventDefault();\n  console.log(input.value.trim());\n});"
          }
        ],
        "practice": "Build a to-do list: an input, an Add button and a list. Clicking an item should toggle a done class.",
        "quiz": {
          "q": "Which method attaches a click handler to an element?",
          "options": [
            "onclickAdd()",
            "addEventListener()",
            "listen()",
            "attachClick()"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 10,
      "course_id": 2,
      "position": 5,
      "title": "Fetch API and a mini project",
      "minutes": 60,
      "summary": "Fetch data from an API with async/await and show it on the page.",
      "content": {
        "objectives": [
          "Call an API with fetch",
          "Use async/await and try/catch",
          "Render the result in the DOM"
        ],
        "steps": [
          {
            "title": "What is an API",
            "text": "An API is a web address that returns data, usually as JSON. Your page requests it and displays the result.",
            "code": null
          },
          {
            "title": "fetch with async/await",
            "text": "fetch returns a promise. await waits for it, and response.json() parses the body.",
            "code": "async function loadUsers() {\n  const res = await fetch(\"https://jsonplaceholder.typicode.com/users\");\n  if (!res.ok) throw new Error(\"Request failed: \" + res.status);\n  return res.json();\n}"
          },
          {
            "title": "Handle errors",
            "text": "Networks fail. Wrap the call in try/catch and show a friendly message instead of a blank page.",
            "code": "try {\n  const users = await loadUsers();\n  render(users);\n} catch (err) {\n  list.textContent = \"Could not load data. Please try again.\";\n}"
          },
          {
            "title": "Render the data",
            "text": "Loop over the results and build list items. Use textContent, not innerHTML, for text from outside so it cannot inject HTML.",
            "code": "function render(users) {\n  list.innerHTML = \"\";\n  users.forEach(u => {\n    const li = document.createElement(\"li\");\n    li.textContent = u.name + \" - \" + u.email;\n    list.append(li);\n  });\n}"
          }
        ],
        "practice": "Mini project: build a user directory with a search box that filters the fetched users as you type. Show a loading message and an error message.",
        "quiz": {
          "q": "What does await do inside an async function?",
          "options": [
            "Stops the whole browser",
            "Waits for a promise to finish before continuing",
            "Creates a new thread",
            "Reloads the page"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 11,
      "course_id": 3,
      "position": 1,
      "title": "PHP basics and project structure",
      "minutes": 40,
      "summary": "Set up XAMPP, write your first PHP page and organise a project sensibly.",
      "content": {
        "objectives": [
          "Run PHP on localhost",
          "Use variables, arrays and output",
          "Split a page into reusable includes"
        ],
        "steps": [
          {
            "title": "Set up the environment",
            "text": "Install XAMPP, start Apache and MySQL, and put your project in the htdocs folder. Open http://localhost/yourproject/ to see it run. PHP code only works through the server, never by double-clicking the file.",
            "code": null
          },
          {
            "title": "Your first PHP file",
            "text": "PHP runs on the server and sends plain HTML to the browser. Code lives between the PHP tags.",
            "code": "<?php\n$name = \"Asha\";\n$skills = [\"HTML\", \"PHP\", \"MySQL\"];\n?>\n<h1>Hello, <?= htmlspecialchars($name) ?></h1>\n<ul>\n<?php foreach ($skills as $s): ?>\n  <li><?= htmlspecialchars($s) ?></li>\n<?php endforeach; ?>\n</ul>"
          },
          {
            "title": "Reuse with includes",
            "text": "Put the shared top and bottom of the page in header.php and footer.php, then include them on every page so a change is made once.",
            "code": "<?php include \"header.php\"; ?>\n<main>Page content</main>\n<?php include \"footer.php\"; ?>"
          },
          {
            "title": "Keep settings in one file",
            "text": "Create dbconfig.php for the database connection and helper functions, and include it from every page that needs the database.",
            "code": null
          }
        ],
        "practice": "Create index.php and about.php that share header.php and footer.php, and print a list of five skills from an array.",
        "quiz": {
          "q": "Where does PHP code run?",
          "options": [
            "In the browser",
            "On the server",
            "In the database",
            "In the CSS file"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 12,
      "course_id": 3,
      "position": 2,
      "title": "MySQL design and prepared statements",
      "minutes": 55,
      "summary": "Design tables with keys, connect with mysqli and always use prepared statements.",
      "content": {
        "objectives": [
          "Design tables and relationships",
          "Connect to MySQL with mysqli",
          "Prevent SQL injection with prepared statements"
        ],
        "steps": [
          {
            "title": "Design the tables",
            "text": "Give every table a primary key. Use a foreign key to link tables, for example enrollments point to a user and a course. Add UNIQUE where duplicates make no sense, such as an email address.",
            "code": "CREATE TABLE users (\n  id INT AUTO_INCREMENT PRIMARY KEY,\n  email VARCHAR(150) NOT NULL UNIQUE,\n  password_hash VARCHAR(255) NOT NULL\n);"
          },
          {
            "title": "Connect to the database",
            "text": "Create the connection once in a config file and stop with a friendly message if it fails.",
            "code": "$con = mysqli_connect(\"localhost\", \"root\", \"\", \"codecrack\");\nif (!$con) { die(\"Database connection failed.\"); }\nmysqli_set_charset($con, \"utf8mb4\");"
          },
          {
            "title": "Never put user input in SQL",
            "text": "Joining user input into a query allows SQL injection, where an attacker changes your query. Use placeholders instead: the data is sent separately from the SQL.",
            "code": "$st = mysqli_prepare($con, \"SELECT id, email FROM users WHERE email = ?\");\nmysqli_stmt_bind_param($st, \"s\", $email);\nmysqli_stmt_execute($st);\n$user = mysqli_fetch_assoc(mysqli_stmt_get_result($st));"
          },
          {
            "title": "Test it",
            "text": "Try the value ' OR '1'='1 in your login form. With a prepared statement it is treated as plain text and nothing breaks.",
            "code": null
          }
        ],
        "practice": "Create a products table, insert three rows with phpMyAdmin, and write a PHP page that lists them using a prepared statement.",
        "quiz": {
          "q": "What protects a query from SQL injection?",
          "options": [
            "Escaping with addslashes only",
            "Prepared statements",
            "Hiding the form",
            "Using GET instead of POST"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 13,
      "course_id": 3,
      "position": 3,
      "title": "Registration, login and sessions",
      "minutes": 60,
      "summary": "Build registration and login with hashed passwords and sessions.",
      "content": {
        "objectives": [
          "Hash passwords correctly",
          "Verify a login",
          "Protect pages with sessions"
        ],
        "steps": [
          {
            "title": "Register: validate and hash",
            "text": "Validate name, email and password length. Store only password_hash output, never the plain password.",
            "code": "$hash = password_hash($password, PASSWORD_DEFAULT);\n$st = mysqli_prepare($con, \"INSERT INTO users (email, password_hash) VALUES (?, ?)\");\nmysqli_stmt_bind_param($st, \"ss\", $email, $hash);\nmysqli_stmt_execute($st);"
          },
          {
            "title": "Login: verify",
            "text": "Find the user by email, then compare with password_verify. Use the same error message whether the email or the password was wrong.",
            "code": "if ($user && password_verify($password, $user[\"password_hash\"])) {\n    session_regenerate_id(true);\n    $_SESSION[\"uid\"] = $user[\"id\"];\n    header(\"Location: dashboard.php\");\n    exit;\n}\n$error = \"Incorrect email or password.\";"
          },
          {
            "title": "Protect pages",
            "text": "Start the session on every page and send visitors who are not logged in to the login page.",
            "code": "session_start();\nif (!isset($_SESSION[\"uid\"])) {\n    header(\"Location: login.php\");\n    exit;\n}"
          },
          {
            "title": "Log out",
            "text": "Destroy the session and redirect. Do the logout with a POST form so other sites cannot log your user out with a link.",
            "code": "$_SESSION = [];\nsession_destroy();\nheader(\"Location: login.php\");"
          }
        ],
        "practice": "Build register.php, login.php, dashboard.php and logout.php. Confirm that dashboard.php redirects when you are logged out.",
        "quiz": {
          "q": "Which function checks a password against its stored hash?",
          "options": [
            "md5()",
            "password_verify()",
            "hash_equals()",
            "strcmp()"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 14,
      "course_id": 3,
      "position": 4,
      "title": "CRUD operations and validation",
      "minutes": 60,
      "summary": "Create, read, update and delete records with validation.",
      "content": {
        "objectives": [
          "Implement the four CRUD operations",
          "Validate input on the server",
          "Redirect after POST"
        ],
        "steps": [
          {
            "title": "Create",
            "text": "Validate first, then insert with a prepared statement. Redirect after success so a refresh does not send the form twice (the Post/Redirect/Get pattern).",
            "code": "if (trim($title) === \"\" || strlen($title) > 120) { $error = \"Enter a title up to 120 characters.\"; }"
          },
          {
            "title": "Read",
            "text": "Select rows with a prepared statement and print each value through htmlspecialchars.",
            "code": "$rows = db_all(\"SELECT id, title FROM notes WHERE uid = ? ORDER BY id DESC\", \"i\", $uid);"
          },
          {
            "title": "Update and delete",
            "text": "Always include the owner in the WHERE clause so one user cannot change another user's data.",
            "code": "UPDATE notes SET title = ? WHERE id = ? AND uid = ?\nDELETE FROM notes WHERE id = ? AND uid = ?"
          },
          {
            "title": "Validate on the server",
            "text": "Browser checks are a convenience, not security. Check every value again in PHP: required, length, format and range.",
            "code": null
          }
        ],
        "practice": "Build a notes app where each logged-in user can add, edit and delete only their own notes.",
        "quiz": {
          "q": "Why include uid in the UPDATE ... WHERE clause?",
          "options": [
            "It makes queries faster",
            "So users can only change their own rows",
            "It is required by MySQL",
            "It sorts the rows"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 15,
      "course_id": 3,
      "position": 5,
      "title": "Security: CSRF, XSS and roles",
      "minutes": 50,
      "summary": "Defend against CSRF and XSS and restrict pages by role.",
      "content": {
        "objectives": [
          "Escape output to stop XSS",
          "Protect forms with CSRF tokens",
          "Restrict pages with roles"
        ],
        "steps": [
          {
            "title": "XSS: escape every output",
            "text": "If you print user input as it is, an attacker can inject a script into your page. Escape with htmlspecialchars every time.",
            "code": "function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, \"UTF-8\"); }\necho e($comment);"
          },
          {
            "title": "CSRF: add a token",
            "text": "A malicious site can make a logged-in user's browser submit a form to yours. Put a random token in every POST form and check it.",
            "code": "$_SESSION[\"csrf\"] ??= bin2hex(random_bytes(32));\n// in the form:\n<input type=\"hidden\" name=\"csrf\" value=\"<?= e($_SESSION[\"csrf\"]) ?>\">\n// on submit:\nif (!hash_equals($_SESSION[\"csrf\"], $_POST[\"csrf\"] ?? \"\")) { http_response_code(400); exit; }"
          },
          {
            "title": "Roles",
            "text": "Store a role such as student or admin and check it on the server for every admin page.",
            "code": "if (($_SESSION[\"role\"] ?? \"\") !== \"admin\") {\n    http_response_code(403);\n    exit(\"Access denied.\");\n}"
          },
          {
            "title": "Security checklist",
            "text": "Prepared statements, password hashing, escaped output, CSRF tokens, role checks and session regeneration on login. If you can explain each one in an interview, you stand out.",
            "code": null
          }
        ],
        "practice": "Add CSRF tokens to your notes app and an admin-only page. Try submitting a form without the token and confirm it is rejected.",
        "quiz": {
          "q": "What does htmlspecialchars help prevent?",
          "options": [
            "SQL injection",
            "XSS",
            "CSRF",
            "Brute force"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 16,
      "course_id": 4,
      "position": 1,
      "title": "Python syntax and data types",
      "minutes": 35,
      "summary": "Learn Python syntax, core data types and how to read and print values.",
      "content": {
        "objectives": [
          "Run a Python script",
          "Use numbers, strings, lists and dictionaries",
          "Read input and print output"
        ],
        "steps": [
          {
            "title": "Run Python",
            "text": "Install Python 3, create hello.py and run it from the terminal with python hello.py.",
            "code": "print(\"Hello, Python!\")"
          },
          {
            "title": "Variables and types",
            "text": "Python needs no keywords to declare variables, and indentation (not braces) defines blocks.",
            "code": "name = \"Asha\"\nage = 20\nprice = 99.5\nis_student = True\nprint(f\"{name} is {age} years old\")"
          },
          {
            "title": "Lists and dictionaries",
            "text": "Lists hold ordered items; dictionaries hold key-value pairs.",
            "code": "skills = [\"HTML\", \"Python\"]\nskills.append(\"SQL\")\nprofile = {\"name\": \"Asha\", \"city\": \"Vadodara\"}\nprint(profile[\"city\"], len(skills))"
          },
          {
            "title": "Conditions, loops and input",
            "text": "Remember that the colon and the indentation are required.",
            "code": "n = int(input(\"Enter a number: \"))\nif n % 2 == 0:\n    print(\"even\")\nelse:\n    print(\"odd\")\nfor skill in skills:\n    print(skill)"
          }
        ],
        "practice": "Write a script that asks for three marks, prints the average and says Pass if it is 40 or more.",
        "quiz": {
          "q": "What defines a code block in Python?",
          "options": [
            "Curly braces",
            "Indentation",
            "Semicolons",
            "Parentheses"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 17,
      "course_id": 4,
      "position": 2,
      "title": "Functions, modules and packages",
      "minutes": 40,
      "summary": "Write functions, import modules and organise code into packages.",
      "content": {
        "objectives": [
          "Define functions with defaults",
          "Import from the standard library",
          "Split code into your own modules"
        ],
        "steps": [
          {
            "title": "Functions",
            "text": "Use def, give parameters default values, and add a short docstring.",
            "code": "def greet(name, greeting=\"Hello\"):\n    \"\"\"Return a greeting for the given name.\"\"\"\n    return f\"{greeting}, {name}!\"\n\nprint(greet(\"Asha\"))"
          },
          {
            "title": "Standard library",
            "text": "Python ships with many modules. Import what you need.",
            "code": "import random\nfrom datetime import date\nprint(random.randint(1, 6), date.today())"
          },
          {
            "title": "Your own module",
            "text": "Move related functions into a file such as utils.py, then import them elsewhere.",
            "code": "# utils.py\ndef average(nums):\n    return sum(nums) / len(nums)\n\n# main.py\nfrom utils import average\nprint(average([70, 80, 90]))"
          },
          {
            "title": "Virtual environments",
            "text": "Create one per project so packages do not clash: python -m venv .venv, activate it, then pip install what you need.",
            "code": "python -m venv .venv\npip install requests"
          }
        ],
        "practice": "Create utils.py with average(), maximum() and minimum(), and a main.py that imports and uses all three.",
        "quiz": {
          "q": "Which keyword imports a function from a module?",
          "options": [
            "include",
            "import",
            "require",
            "using"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 18,
      "course_id": 4,
      "position": 3,
      "title": "Working with files and JSON",
      "minutes": 45,
      "summary": "Read and write files and store structured data as JSON.",
      "content": {
        "objectives": [
          "Open files safely with with",
          "Work with CSV-like text",
          "Read and write JSON"
        ],
        "steps": [
          {
            "title": "Read and write text",
            "text": "The with statement closes the file for you, even if an error happens.",
            "code": "with open(\"notes.txt\", \"w\", encoding=\"utf-8\") as f:\n    f.write(\"Learn Python\\n\")\nwith open(\"notes.txt\", encoding=\"utf-8\") as f:\n    for line in f:\n        print(line.strip())"
          },
          {
            "title": "JSON",
            "text": "JSON is the common format for data exchange. json.dump writes it and json.load reads it.",
            "code": "import json\ntasks = [{\"title\": \"Practice\", \"done\": False}]\nwith open(\"tasks.json\", \"w\") as f:\n    json.dump(tasks, f, indent=2)\nwith open(\"tasks.json\") as f:\n    print(json.load(f))"
          },
          {
            "title": "Handle missing files",
            "text": "Catch the error you expect instead of letting the program crash.",
            "code": "try:\n    with open(\"tasks.json\") as f:\n        tasks = json.load(f)\nexcept FileNotFoundError:\n    tasks = []"
          },
          {
            "title": "Paths",
            "text": "Use pathlib for file paths that work on every operating system.",
            "code": "from pathlib import Path\nprint(Path(\"data\") / \"tasks.json\")"
          }
        ],
        "practice": "Build a script that saves a to-do list to tasks.json, loads it on start and starts empty if the file is missing.",
        "quiz": {
          "q": "Why use a with block when opening a file?",
          "options": [
            "It is faster",
            "It closes the file automatically",
            "It encrypts the file",
            "It is required for JSON"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 19,
      "course_id": 4,
      "position": 4,
      "title": "Calling APIs with requests",
      "minutes": 45,
      "summary": "Call web APIs with the requests library and handle errors.",
      "content": {
        "objectives": [
          "Install and use requests",
          "Read JSON responses",
          "Handle timeouts and bad status codes"
        ],
        "steps": [
          {
            "title": "Install requests",
            "text": "Install it inside your virtual environment.",
            "code": "pip install requests"
          },
          {
            "title": "Make a request",
            "text": "get() returns a response. Always set a timeout so your program never waits forever.",
            "code": "import requests\nres = requests.get(\"https://api.github.com/users/octocat\", timeout=10)\nprint(res.status_code)\ndata = res.json()\nprint(data[\"public_repos\"])"
          },
          {
            "title": "Handle errors",
            "text": "raise_for_status turns bad status codes (404, 500) into exceptions you can catch.",
            "code": "try:\n    res = requests.get(url, timeout=10)\n    res.raise_for_status()\nexcept requests.RequestException as err:\n    print(\"Request failed:\", err)"
          },
          {
            "title": "Pass parameters",
            "text": "Let requests build the query string for you.",
            "code": "requests.get(\"https://api.example.com/search\", params={\"q\": \"python\"}, timeout=10)"
          }
        ],
        "practice": "Write a script that asks for a GitHub username and prints the name, public repositories and followers, with a friendly message for unknown users.",
        "quiz": {
          "q": "Which call raises an exception for HTTP 404 or 500?",
          "options": [
            "res.json()",
            "res.raise_for_status()",
            "res.ok()",
            "res.close()"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 20,
      "course_id": 4,
      "position": 5,
      "title": "Build a command-line tool",
      "minutes": 60,
      "summary": "Combine everything into a command-line tool with argparse.",
      "content": {
        "objectives": [
          "Parse command-line arguments",
          "Structure a small project",
          "Prepare it for your portfolio"
        ],
        "steps": [
          {
            "title": "Plan the tool",
            "text": "Build a task manager with the commands add, list and done. Tasks are stored in tasks.json using what you learned in the file lesson.",
            "code": null
          },
          {
            "title": "Parse arguments",
            "text": "argparse builds the command-line interface and the --help text for you.",
            "code": "import argparse\nparser = argparse.ArgumentParser(description=\"Simple task manager\")\nsub = parser.add_subparsers(dest=\"cmd\", required=True)\nadd = sub.add_parser(\"add\"); add.add_argument(\"title\")\nsub.add_parser(\"list\")\ndone = sub.add_parser(\"done\"); done.add_argument(\"number\", type=int)\nargs = parser.parse_args()"
          },
          {
            "title": "Wire up the commands",
            "text": "Load tasks, run the chosen command, then save.",
            "code": "tasks = load_tasks()\nif args.cmd == \"add\":\n    tasks.append({\"title\": args.title, \"done\": False})\nelif args.cmd == \"list\":\n    for i, t in enumerate(tasks, 1):\n        print(i, \"[x]\" if t[\"done\"] else \"[ ]\", t[\"title\"])\nelif args.cmd == \"done\":\n    tasks[args.number - 1][\"done\"] = True\nsave_tasks(tasks)"
          },
          {
            "title": "Ship it",
            "text": "Add a README with install and usage examples, a .gitignore, and push the project to GitHub. This is a portfolio piece.",
            "code": null
          }
        ],
        "practice": "Finish the tool, add a delete command and push it to GitHub with a README.",
        "quiz": {
          "q": "Which module builds a command-line interface?",
          "options": [
            "json",
            "argparse",
            "random",
            "pathlib"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 21,
      "course_id": 5,
      "position": 1,
      "title": "Components and JSX",
      "minutes": 40,
      "summary": "Create a React project and build your first components with JSX.",
      "content": {
        "objectives": [
          "Create a project with Vite",
          "Write function components",
          "Write JSX correctly"
        ],
        "steps": [
          {
            "title": "Create the project",
            "text": "You need Node.js installed. Vite creates a fast React project.",
            "code": "npm create vite@latest my-app -- --template react\ncd my-app\nnpm install\nnpm run dev"
          },
          {
            "title": "A component is a function",
            "text": "A component is a function that returns JSX. Its name must start with a capital letter.",
            "code": "function Welcome() {\n  return <h1>Hello, React!</h1>;\n}\nexport default Welcome;"
          },
          {
            "title": "JSX rules",
            "text": "Return one parent element, close every tag, use className instead of class, and put JavaScript in curly braces.",
            "code": "function Card() {\n  const title = \"Learn React\";\n  return (\n    <div className=\"card\">\n      <h2>{title}</h2>\n      <p>{2 + 3} lessons</p>\n    </div>\n  );\n}"
          },
          {
            "title": "Compose components",
            "text": "Use components inside other components, like HTML tags.",
            "code": "function App() {\n  return (\n    <>\n      <Welcome />\n      <Card />\n    </>\n  );\n}"
          }
        ],
        "practice": "Create Header, Footer and Card components and combine them in App.",
        "quiz": {
          "q": "What must a React component name start with?",
          "options": [
            "A number",
            "A lowercase letter",
            "A capital letter",
            "An underscore"
          ],
          "answer": 2
        }
      }
    },
    {
      "id": 22,
      "course_id": 5,
      "position": 2,
      "title": "Props, state and events",
      "minutes": 50,
      "summary": "Pass data with props and keep changing data in state.",
      "content": {
        "objectives": [
          "Pass and read props",
          "Use useState",
          "Handle events"
        ],
        "steps": [
          {
            "title": "Props",
            "text": "Props are the inputs of a component. They are read-only.",
            "code": "function Course({ title, level }) {\n  return <p>{title} ({level})</p>;\n}\n<Course title=\"React\" level=\"Intermediate\" />"
          },
          {
            "title": "State with useState",
            "text": "State is data that changes over time. When it changes, React re-renders the component.",
            "code": "import { useState } from \"react\";\n\nfunction Counter() {\n  const [count, setCount] = useState(0);\n  return (\n    <button onClick={() => setCount(count + 1)}>\n      Clicked {count} times\n    </button>\n  );\n}"
          },
          {
            "title": "Never change state directly",
            "text": "Always call the setter with a new value. For arrays, create a new array instead of mutating the old one.",
            "code": "setItems([...items, newItem]);\nsetItems(items.filter(i => i.id !== id));"
          },
          {
            "title": "Render lists",
            "text": "Use map and give each item a stable key.",
            "code": "<ul>\n  {items.map(i => <li key={i.id}>{i.title}</li>)}\n</ul>"
          }
        ],
        "practice": "Build a to-do list where you can add and remove items using state.",
        "quiz": {
          "q": "How do you update state in React?",
          "options": [
            "Change the variable directly",
            "Call the setter function",
            "Use document.write",
            "Reload the page"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 23,
      "course_id": 5,
      "position": 3,
      "title": "Effects and data fetching",
      "minutes": 55,
      "summary": "Run side effects such as data fetching with useEffect.",
      "content": {
        "objectives": [
          "Understand useEffect and its dependency array",
          "Fetch data when a component loads",
          "Show loading and error states"
        ],
        "steps": [
          {
            "title": "What is an effect",
            "text": "An effect runs code after the component renders, such as fetching data or setting a timer.",
            "code": null
          },
          {
            "title": "Fetch on load",
            "text": "An empty dependency array [] means: run once, after the first render.",
            "code": "import { useEffect, useState } from \"react\";\n\nfunction Users() {\n  const [users, setUsers] = useState([]);\n  useEffect(() => {\n    fetch(\"https://jsonplaceholder.typicode.com/users\")\n      .then(r => r.json())\n      .then(setUsers);\n  }, []);\n  return <ul>{users.map(u => <li key={u.id}>{u.name}</li>)}</ul>;\n}"
          },
          {
            "title": "Loading and errors",
            "text": "Track both in state so the user always sees what is happening.",
            "code": "const [loading, setLoading] = useState(true);\nconst [error, setError] = useState(\"\");\n// set loading false in finally, set error in catch"
          },
          {
            "title": "Dependencies",
            "text": "List every value the effect uses. When one changes, the effect runs again, which is how a search box can refetch results.",
            "code": null
          }
        ],
        "practice": "Build a user list that shows Loading..., an error message on failure and the data on success.",
        "quiz": {
          "q": "What does an empty dependency array [] do in useEffect?",
          "options": [
            "Runs on every render",
            "Runs once after the first render",
            "Never runs",
            "Runs before render"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 24,
      "course_id": 5,
      "position": 4,
      "title": "Forms and routing",
      "minutes": 55,
      "summary": "Handle controlled forms and add multiple pages with React Router.",
      "content": {
        "objectives": [
          "Build controlled inputs",
          "Validate before submit",
          "Add routes and links"
        ],
        "steps": [
          {
            "title": "Controlled inputs",
            "text": "The input value comes from state, and every change updates state.",
            "code": "const [email, setEmail] = useState(\"\");\n<input value={email} onChange={e => setEmail(e.target.value)} />"
          },
          {
            "title": "Submit and validate",
            "text": "Prevent the page reload, validate, then show a message.",
            "code": "function handleSubmit(e) {\n  e.preventDefault();\n  if (!email.includes(\"@\")) return setError(\"Enter a valid email.\");\n  setError(\"\");\n}"
          },
          {
            "title": "Install the router",
            "text": "React Router lets one app show different pages.",
            "code": "npm install react-router-dom"
          },
          {
            "title": "Define routes",
            "text": "Wrap the app in BrowserRouter, declare routes and navigate with Link (not a tag) so the page does not reload.",
            "code": "<BrowserRouter>\n  <nav><Link to=\"/\">Home</Link> <Link to=\"/about\">About</Link></nav>\n  <Routes>\n    <Route path=\"/\" element={<Home />} />\n    <Route path=\"/about\" element={<About />} />\n  </Routes>\n</BrowserRouter>"
          }
        ],
        "practice": "Create a contact form with validation and a three-page app (Home, About, Contact) with navigation.",
        "quiz": {
          "q": "Which component navigates without a full page reload?",
          "options": [
            "<a>",
            "<Link>",
            "<Route>",
            "<Switch>"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 25,
      "course_id": 5,
      "position": 5,
      "title": "Build and deploy a React app",
      "minutes": 60,
      "summary": "Build for production and deploy your React app online.",
      "content": {
        "objectives": [
          "Create a production build",
          "Deploy to a free host",
          "Write a good project README"
        ],
        "steps": [
          {
            "title": "Choose a small project",
            "text": "Pick something you can finish: a weather app, a movie finder or a task board. Finished and deployed beats big and unfinished.",
            "code": null
          },
          {
            "title": "Build for production",
            "text": "This command creates an optimised dist folder.",
            "code": "npm run build\nnpm run preview"
          },
          {
            "title": "Deploy",
            "text": "Push the project to GitHub, then import the repository in Netlify or Vercel. They build it and give you a public URL. Add the URL to your GitHub repository description.",
            "code": null
          },
          {
            "title": "Write the README",
            "text": "Include what the app does, a screenshot, the tech stack, how to run it locally and the live link. Recruiters read this first.",
            "code": null
          }
        ],
        "practice": "Deploy your project and add the live link and screenshot to your README and portfolio.",
        "quiz": {
          "q": "Which command creates the optimised production build in Vite?",
          "options": [
            "npm start",
            "npm run build",
            "npm install",
            "npm test"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 26,
      "course_id": 6,
      "position": 1,
      "title": "Git basics: commit and history",
      "minutes": 30,
      "summary": "Track changes with commits and read your project history.",
      "content": {
        "objectives": [
          "Initialise a repository",
          "Stage and commit changes",
          "Read history with git log"
        ],
        "steps": [
          {
            "title": "Install and configure",
            "text": "Tell Git who you are once on your computer.",
            "code": "git config --global user.name \"Your Name\"\ngit config --global user.email \"you@example.com\""
          },
          {
            "title": "Create a repository",
            "text": "Inside a project folder, run:",
            "code": "git init\ngit status"
          },
          {
            "title": "Stage and commit",
            "text": "Stage the files you want, then save a snapshot with a clear message that says what changed and why.",
            "code": "git add index.html\ngit commit -m \"Add homepage layout\""
          },
          {
            "title": "Look back",
            "text": "See history and what changed. Use .gitignore to keep files such as node_modules and passwords out of the repository.",
            "code": "git log --oneline\ngit diff"
          }
        ],
        "practice": "Create a repository, make four commits with clear messages and show the history with git log --oneline.",
        "quiz": {
          "q": "Which command saves a snapshot of staged changes?",
          "options": [
            "git add",
            "git commit",
            "git push",
            "git init"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 27,
      "course_id": 6,
      "position": 2,
      "title": "Branching and merging",
      "minutes": 40,
      "summary": "Work on features safely with branches and merge them back.",
      "content": {
        "objectives": [
          "Create and switch branches",
          "Merge a branch",
          "Delete merged branches"
        ],
        "steps": [
          {
            "title": "Why branches",
            "text": "A branch is an independent line of work. You can build a feature without breaking the stable main branch.",
            "code": null
          },
          {
            "title": "Create and switch",
            "text": "Make a branch for each task.",
            "code": "git switch -c feature/contact-form\ngit branch"
          },
          {
            "title": "Work and commit",
            "text": "Edit files and commit as usual. Only this branch changes.",
            "code": "git add .\ngit commit -m \"Add contact form\""
          },
          {
            "title": "Merge",
            "text": "Go back to main, merge the feature, then delete the branch.",
            "code": "git switch main\ngit merge feature/contact-form\ngit branch -d feature/contact-form"
          }
        ],
        "practice": "Create a feature branch, add two commits, merge it into main and delete the branch.",
        "quiz": {
          "q": "Which command creates a new branch and switches to it?",
          "options": [
            "git switch -c name",
            "git merge name",
            "git commit name",
            "git clone name"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 28,
      "course_id": 6,
      "position": 3,
      "title": "Resolving merge conflicts",
      "minutes": 35,
      "summary": "Understand why conflicts happen and resolve them calmly.",
      "content": {
        "objectives": [
          "Recognise conflict markers",
          "Resolve and complete a merge",
          "Reduce future conflicts"
        ],
        "steps": [
          {
            "title": "Why conflicts happen",
            "text": "A conflict appears when two branches change the same lines. Git cannot guess which version is right, so it asks you.",
            "code": null
          },
          {
            "title": "Read the markers",
            "text": "Git marks the file. Everything between <<<<<<< and ======= is your branch, and between ======= and >>>>>>> is the other branch.",
            "code": "<<<<<<< HEAD\n<h1>Welcome</h1>\n=======\n<h1>Welcome to CodeCrack</h1>\n>>>>>>> feature/title"
          },
          {
            "title": "Resolve",
            "text": "Edit the file to the final version you want and remove all markers. Then finish the merge.",
            "code": "git add index.html\ngit commit"
          },
          {
            "title": "Avoid pain",
            "text": "Pull often, keep branches short-lived and keep changes small. If a merge goes wrong, git merge --abort returns you to the state before it.",
            "code": null
          }
        ],
        "practice": "Create a conflict on purpose with two branches editing the same line, then resolve it.",
        "quiz": {
          "q": "What does git merge --abort do?",
          "options": [
            "Deletes the branch",
            "Cancels the merge and restores the previous state",
            "Pushes to GitHub",
            "Resolves conflicts automatically"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 29,
      "course_id": 6,
      "position": 4,
      "title": "Pull requests and code review",
      "minutes": 40,
      "summary": "Push to GitHub, open a pull request and take part in code review.",
      "content": {
        "objectives": [
          "Push a branch to GitHub",
          "Open a pull request",
          "Give and receive review comments"
        ],
        "steps": [
          {
            "title": "Connect GitHub",
            "text": "Create an empty repository on GitHub, then connect and push.",
            "code": "git remote add origin https://github.com/you/project.git\ngit push -u origin main"
          },
          {
            "title": "Push a feature branch",
            "text": "Work on a branch, then push it.",
            "code": "git push -u origin feature/contact-form"
          },
          {
            "title": "Open a pull request",
            "text": "On GitHub, click Compare and pull request. Write a short title, explain what changed and why, and add a screenshot if the UI changed.",
            "code": null
          },
          {
            "title": "Review and merge",
            "text": "Reviewers leave comments on specific lines. Reply, push fixes to the same branch (the PR updates itself) and merge when approved. Be kind and specific in reviews.",
            "code": null
          }
        ],
        "practice": "Push a feature branch of one of your projects and open a pull request on your own repository. Review it as if it were a teammate's.",
        "quiz": {
          "q": "What is a pull request?",
          "options": [
            "A request to download code",
            "A proposal to merge a branch, open for review",
            "A way to delete a branch",
            "A backup copy"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 30,
      "course_id": 6,
      "position": 5,
      "title": "Building a strong GitHub profile",
      "minutes": 30,
      "summary": "Turn your GitHub account into a portfolio that impresses recruiters.",
      "content": {
        "objectives": [
          "Write a profile README",
          "Pin your best projects",
          "Write professional repository READMEs"
        ],
        "steps": [
          {
            "title": "Profile basics",
            "text": "Add a clear photo, your real name, your location and a one-line bio such as 'Web developer | PHP, JavaScript, MySQL'.",
            "code": null
          },
          {
            "title": "Profile README",
            "text": "Create a repository named exactly like your username and add a README.md. It appears at the top of your profile.",
            "code": "# Hi, I am Asha\nWeb developer focused on PHP and JavaScript.\n\n## Projects\n- CodeCrack - PHP and MySQL learning platform"
          },
          {
            "title": "Pin your best six",
            "text": "Pin the repositories you are proudest of. Each needs a description, a README with screenshots, setup steps and a live demo link if possible.",
            "code": null
          },
          {
            "title": "Keep it active",
            "text": "Commit regularly, use clear commit messages and avoid leaving secrets or passwords in the history. Put the profile link on your resume.",
            "code": null
          }
        ],
        "practice": "Create your profile README, pin four repositories and improve each README with a screenshot and setup steps.",
        "quiz": {
          "q": "What is the name of the repository that creates a profile README?",
          "options": [
            "readme",
            "profile",
            "Exactly your GitHub username",
            "portfolio"
          ],
          "answer": 2
        }
      }
    },
    {
      "id": 31,
      "course_id": 7,
      "position": 1,
      "title": "Tables, keys and relationships",
      "minutes": 35,
      "summary": "Model data with primary and foreign keys.",
      "content": {
        "objectives": [
          "Explain primary and foreign keys",
          "Create two related tables"
        ],
        "steps": [
          {
            "title": "One row, one fact",
            "text": "Each table stores one kind of thing. A primary key identifies a row; a foreign key points to a row in another table.",
            "code": null
          },
          {
            "title": "Create related tables",
            "text": "Order matters: create the parent table first.",
            "code": "CREATE TABLE users (\n  id INT PRIMARY KEY AUTO_INCREMENT,\n  email VARCHAR(120) NOT NULL UNIQUE\n);\nCREATE TABLE orders (\n  id INT PRIMARY KEY AUTO_INCREMENT,\n  user_id INT NOT NULL,\n  total DECIMAL(10,2),\n  FOREIGN KEY (user_id) REFERENCES users(id)\n);"
          }
        ],
        "practice": "Design tables for a library: books, members and loans. Mark every key.",
        "quiz": {
          "q": "What does a foreign key do?",
          "options": [
            "Encrypts a column",
            "Links a row to a row in another table",
            "Sorts the table",
            "Deletes duplicates"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 32,
      "course_id": 7,
      "position": 2,
      "title": "Joins",
      "minutes": 35,
      "summary": "Combine rows from several tables.",
      "content": {
        "objectives": [
          "Write INNER and LEFT joins",
          "Choose the right join"
        ],
        "steps": [
          {
            "title": "INNER JOIN",
            "text": "INNER JOIN returns only rows that match in both tables.",
            "code": "SELECT u.email, o.total\nFROM users u\nINNER JOIN orders o ON o.user_id = u.id;"
          },
          {
            "title": "LEFT JOIN",
            "text": "LEFT JOIN keeps every row from the left table, with NULL where nothing matches. Use it to find users with no orders.",
            "code": "SELECT u.email\nFROM users u\nLEFT JOIN orders o ON o.user_id = u.id\nWHERE o.id IS NULL;"
          }
        ],
        "practice": "List every member and how many loans they have, including members with zero.",
        "quiz": {
          "q": "Which join keeps all rows of the left table?",
          "options": [
            "INNER JOIN",
            "LEFT JOIN",
            "CROSS JOIN only",
            "None"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 33,
      "course_id": 7,
      "position": 3,
      "title": "CTEs and window functions",
      "minutes": 40,
      "summary": "Rank and compare rows without losing detail.",
      "content": {
        "objectives": [
          "Write a CTE",
          "Use RANK() and running totals"
        ],
        "steps": [
          {
            "title": "A CTE names a subquery",
            "text": "WITH makes a query readable by naming an intermediate result.",
            "code": "WITH totals AS (\n  SELECT user_id, SUM(total) AS spent\n  FROM orders GROUP BY user_id\n)\nSELECT * FROM totals WHERE spent > 1000;"
          },
          {
            "title": "Window functions",
            "text": "A window function calculates across related rows but keeps every row, unlike GROUP BY.",
            "code": "SELECT user_id, total,\n  RANK() OVER (ORDER BY total DESC) AS rnk,\n  SUM(total) OVER (ORDER BY id) AS running\nFROM orders;"
          }
        ],
        "practice": "Rank the top 3 orders per user with PARTITION BY.",
        "quiz": {
          "q": "How is a window function different from GROUP BY?",
          "options": [
            "It keeps every row",
            "It deletes rows",
            "It needs no data",
            "It only works on text"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 34,
      "course_id": 8,
      "position": 1,
      "title": "C basics: types, input and control flow",
      "minutes": 35,
      "summary": "Write and compile your first C programs.",
      "content": {
        "objectives": [
          "Compile a C program",
          "Use if, for and scanf"
        ],
        "steps": [
          {
            "title": "Hello, C",
            "text": "Compile with gcc and run the result.",
            "code": "#include <stdio.h>\n\nint main(void) {\n    int n;\n    printf(\"Enter a number: \");\n    scanf(\"%d\", &n);\n    for (int i = 1; i <= n; i++) printf(\"%d \", i);\n    return 0;\n}"
          },
          {
            "title": "Why the &",
            "text": "scanf needs the address of the variable so it can write into it.",
            "code": null
          }
        ],
        "practice": "Print the sum of numbers from 1 to n.",
        "quiz": {
          "q": "Which function reads formatted input in C?",
          "options": [
            "printf",
            "scanf",
            "main",
            "gets_value"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 35,
      "course_id": 8,
      "position": 3,
      "title": "Pointers and arrays",
      "minutes": 40,
      "summary": "Understand addresses and memory.",
      "content": {
        "objectives": [
          "Declare and dereference pointers",
          "Relate arrays and pointers"
        ],
        "steps": [
          {
            "title": "A pointer stores an address",
            "text": "* declares a pointer and also dereferences it; & gives an address.",
            "code": "int x = 5;\nint *p = &x;\n*p = 9;   /* x is now 9 */"
          },
          {
            "title": "Arrays decay to pointers",
            "text": "An array name used in most expressions becomes a pointer to its first element, so a[i] equals *(a + i).",
            "code": null
          }
        ],
        "practice": "Write a function that swaps two ints using pointers.",
        "quiz": {
          "q": "What does *p do when p is a pointer?",
          "options": [
            "Takes its address",
            "Reads the value it points to",
            "Frees memory",
            "Declares an array"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 36,
      "course_id": 14,
      "position": 2,
      "title": "C++ classes and OOP",
      "minutes": 40,
      "summary": "Model real things with classes.",
      "content": {
        "objectives": [
          "Write a class",
          "Explain encapsulation"
        ],
        "steps": [
          {
            "title": "A class bundles data and behaviour",
            "text": "Keep fields private and expose methods.",
            "code": "class Account {\n  double balance = 0;\npublic:\n  void deposit(double a) { if (a > 0) balance += a; }\n  double get() const { return balance; }\n};"
          },
          {
            "title": "Why private",
            "text": "Encapsulation lets the class protect its own rules, such as never accepting a negative deposit.",
            "code": null
          }
        ],
        "practice": "Add a withdraw method that refuses to go below zero.",
        "quiz": {
          "q": "What is encapsulation?",
          "options": [
            "Hiding data behind methods",
            "Copying objects",
            "Looping faster",
            "Compiling code"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 37,
      "course_id": 9,
      "position": 1,
      "title": "Classes and objects",
      "minutes": 35,
      "summary": "Create classes and instantiate objects.",
      "content": {
        "objectives": [
          "Write a class with a constructor",
          "Use this and methods"
        ],
        "steps": [
          {
            "title": "A simple class",
            "text": "Constructors set up a new object.",
            "code": "public class Student {\n    private String name;\n    public Student(String name) { this.name = name; }\n    public String getName() { return name; }\n}"
          },
          {
            "title": "Create an object",
            "text": "new allocates the object and calls the constructor.",
            "code": "Student s = new Student(\"Asha\");\nSystem.out.println(s.getName());"
          }
        ],
        "practice": "Add an age field with validation.",
        "quiz": {
          "q": "What does the new keyword do?",
          "options": [
            "Imports a package",
            "Creates an object",
            "Ends a loop",
            "Declares a constant"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 38,
      "course_id": 9,
      "position": 2,
      "title": "Inheritance and polymorphism",
      "minutes": 40,
      "summary": "Reuse and override behaviour.",
      "content": {
        "objectives": [
          "Use extends",
          "Explain polymorphism"
        ],
        "steps": [
          {
            "title": "extends",
            "text": "A subclass inherits fields and methods of its parent.",
            "code": "class Animal { void sound() { System.out.println(\"...\"); } }\nclass Dog extends Animal {\n    @Override void sound() { System.out.println(\"Woof\"); }\n}"
          },
          {
            "title": "Polymorphism",
            "text": "A variable of the parent type can hold a child, and the child's method runs: Animal a = new Dog(); a.sound(); prints Woof.",
            "code": null
          }
        ],
        "practice": "Add a Cat class and loop over a list of Animals.",
        "quiz": {
          "q": "Which keyword makes a class inherit from another?",
          "options": [
            "implements",
            "extends",
            "super only",
            "import"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 39,
      "course_id": 9,
      "position": 3,
      "title": "Interfaces and exceptions",
      "minutes": 40,
      "summary": "Define contracts and handle errors.",
      "content": {
        "objectives": [
          "Implement an interface",
          "Use try/catch"
        ],
        "steps": [
          {
            "title": "Interfaces",
            "text": "An interface lists methods a class promises to provide.",
            "code": "interface Payable { double pay(); }\nclass Salary implements Payable {\n    public double pay() { return 25000; }\n}"
          },
          {
            "title": "Exceptions",
            "text": "Catch only what you can handle.",
            "code": "try {\n    int n = Integer.parseInt(\"abc\");\n} catch (NumberFormatException e) {\n    System.out.println(\"Not a number\");\n}"
          }
        ],
        "practice": "Read a number safely and ask again on bad input.",
        "quiz": {
          "q": "Which block runs the code that may fail?",
          "options": [
            "catch",
            "try",
            "finally only",
            "throws"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 40,
      "course_id": 10,
      "position": 1,
      "title": "Big-O and arrays",
      "minutes": 30,
      "summary": "Measure how code scales.",
      "content": {
        "objectives": [
          "Read basic Big-O",
          "Compare O(n) and O(n^2)"
        ],
        "steps": [
          {
            "title": "Counting steps",
            "text": "Big-O describes how work grows as input grows. A single loop is O(n); a loop inside a loop is O(n^2).",
            "code": null
          },
          {
            "title": "Example",
            "text": "This checks every pair, so it is O(n^2).",
            "code": "def has_dup(a):\n    for i in range(len(a)):\n        for j in range(i + 1, len(a)):\n            if a[i] == a[j]: return True\n    return False"
          }
        ],
        "practice": "Rewrite has_dup in O(n) using a set.",
        "quiz": {
          "q": "A loop inside another loop over n items is usually?",
          "options": [
            "O(1)",
            "O(n)",
            "O(n^2)",
            "O(log n)"
          ],
          "answer": 2
        }
      }
    },
    {
      "id": 41,
      "course_id": 10,
      "position": 2,
      "title": "Stacks and queues",
      "minutes": 35,
      "summary": "LIFO and FIFO structures.",
      "content": {
        "objectives": [
          "Implement a stack",
          "Check balanced brackets"
        ],
        "steps": [
          {
            "title": "Stack = last in, first out",
            "text": "A Python list works as a stack with append and pop.",
            "code": "stack = []\nstack.append(1)\nstack.append(2)\nstack.pop()   # 2"
          },
          {
            "title": "Queue = first in, first out",
            "text": "Use collections.deque so removing from the front is fast.",
            "code": "from collections import deque\nq = deque([1, 2])\nq.popleft()   # 1"
          }
        ],
        "practice": "Check whether a string of (), [] and {} is balanced using a stack.",
        "quiz": {
          "q": "Which structure is first in, first out?",
          "options": [
            "Stack",
            "Queue",
            "Tree",
            "Set"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 42,
      "course_id": 10,
      "position": 3,
      "title": "Sorting and binary search",
      "minutes": 40,
      "summary": "Sort data and find items fast.",
      "content": {
        "objectives": [
          "Write bubble sort",
          "Write binary search"
        ],
        "steps": [
          {
            "title": "Binary search",
            "text": "Works only on sorted data and halves the range every step, so it is O(log n).",
            "code": "def bsearch(a, x):\n    lo, hi = 0, len(a) - 1\n    while lo <= hi:\n        mid = (lo + hi) // 2\n        if a[mid] == x: return mid\n        if a[mid] < x: lo = mid + 1\n        else: hi = mid - 1\n    return -1"
          },
          {
            "title": "Why sort first",
            "text": "Sorting costs time once, then every search is cheap.",
            "code": null
          }
        ],
        "practice": "Implement bubble sort and test it on five lists.",
        "quiz": {
          "q": "Binary search requires the data to be?",
          "options": [
            "Random",
            "Sorted",
            "Unique strings",
            "Small"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 43,
      "course_id": 11,
      "position": 1,
      "title": "DataFrames basics",
      "minutes": 30,
      "summary": "Load and inspect tabular data.",
      "content": {
        "objectives": [
          "Create a DataFrame",
          "Select columns and rows"
        ],
        "steps": [
          {
            "title": "Load a CSV",
            "text": "read_csv returns a DataFrame.",
            "code": "import pandas as pd\ndf = pd.read_csv('prices.csv')\nprint(df.head())\nprint(df.describe())"
          },
          {
            "title": "Select data",
            "text": "Use a column name for a Series and a condition for rows.",
            "code": "high = df[df['close'] > 100]"
          }
        ],
        "practice": "Load any CSV and print the five largest values of one column.",
        "quiz": {
          "q": "Which method shows the first rows?",
          "options": [
            "df.head()",
            "df.top()",
            "df.first_all()",
            "df.view()"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 44,
      "course_id": 11,
      "position": 2,
      "title": "Cleaning and grouping",
      "minutes": 35,
      "summary": "Fix messy data and summarise it.",
      "content": {
        "objectives": [
          "Handle missing values",
          "Use groupby"
        ],
        "steps": [
          {
            "title": "Missing values",
            "text": "Decide to drop or fill, and write down why.",
            "code": "df = df.dropna(subset=['close'])\ndf['volume'] = df['volume'].fillna(0)"
          },
          {
            "title": "groupby",
            "text": "Split, apply and combine.",
            "code": "df.groupby('symbol')['close'].mean()"
          }
        ],
        "practice": "Find the average close per symbol and sort it descending.",
        "quiz": {
          "q": "What does groupby do?",
          "options": [
            "Splits data into groups to summarise",
            "Deletes columns",
            "Saves a file",
            "Draws a chart"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 45,
      "course_id": 11,
      "position": 3,
      "title": "Visualising with Plotly",
      "minutes": 35,
      "summary": "Build interactive charts.",
      "content": {
        "objectives": [
          "Create a line chart",
          "Add a moving average"
        ],
        "steps": [
          {
            "title": "A line chart",
            "text": "Plotly Express builds a chart in one call.",
            "code": "import plotly.express as px\nfig = px.line(df, x='date', y='close')\nfig.show()"
          },
          {
            "title": "Moving average",
            "text": "rolling gives a simple moving average (SMA).",
            "code": "df['sma20'] = df['close'].rolling(20).mean()"
          }
        ],
        "practice": "Plot close and sma20 together.",
        "quiz": {
          "q": "What does rolling(20).mean() compute?",
          "options": [
            "20-period moving average",
            "Total of 20 rows",
            "Median of the file",
            "Row count"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 46,
      "course_id": 12,
      "position": 1,
      "title": "TCP/IP, IP addresses and DNS",
      "minutes": 35,
      "summary": "How data finds its destination.",
      "content": {
        "objectives": [
          "Explain an IP address",
          "Explain what DNS does"
        ],
        "steps": [
          {
            "title": "IP addresses",
            "text": "An IP address identifies a device on a network. TCP makes delivery reliable; IP handles addressing.",
            "code": null
          },
          {
            "title": "DNS",
            "text": "DNS translates names like example.com into IP addresses. Test it from a terminal.",
            "code": "nslookup example.com\nping example.com"
          }
        ],
        "practice": "Run nslookup on three sites and note the addresses.",
        "quiz": {
          "q": "What does DNS do?",
          "options": [
            "Assigns IPs automatically",
            "Translates names to IP addresses",
            "Encrypts traffic",
            "Cools the CPU"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 47,
      "course_id": 12,
      "position": 2,
      "title": "DHCP, LAN and WAN",
      "minutes": 30,
      "summary": "Local and wide area networks.",
      "content": {
        "objectives": [
          "Explain DHCP",
          "Tell LAN from WAN"
        ],
        "steps": [
          {
            "title": "DHCP",
            "text": "DHCP hands out IP addresses automatically, so no one sets them by hand.",
            "code": null
          },
          {
            "title": "LAN vs WAN",
            "text": "A LAN covers a small area such as an office; a WAN connects LANs across cities, and the internet is the largest WAN.",
            "code": "ipconfig /all    # Windows\nip addr          # Linux"
          }
        ],
        "practice": "Find your own IP, gateway and DNS server.",
        "quiz": {
          "q": "Which service assigns IP addresses automatically?",
          "options": [
            "DNS",
            "DHCP",
            "HTTP",
            "FTP"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 48,
      "course_id": 12,
      "position": 3,
      "title": "Troubleshooting hardware and software",
      "minutes": 40,
      "summary": "A repeatable fault-finding method.",
      "content": {
        "objectives": [
          "Follow a troubleshooting process",
          "Use basic diagnostics"
        ],
        "steps": [
          {
            "title": "The method",
            "text": "Identify the problem, test a likely cause, fix it, verify, then document. Change one thing at a time.",
            "code": null
          },
          {
            "title": "Quick checks",
            "text": "Power and cables first, then restart, then logs and device status.",
            "code": "ping 127.0.0.1\nping <gateway>\nping 8.8.8.8"
          }
        ],
        "practice": "Write a checklist for a PC that will not boot.",
        "quiz": {
          "q": "What should you change at a time while troubleshooting?",
          "options": [
            "Everything",
            "One thing",
            "Nothing",
            "Two things"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 49,
      "course_id": 13,
      "position": 1,
      "title": "Test cases and test types",
      "minutes": 30,
      "summary": "Plan what to check.",
      "content": {
        "objectives": [
          "Write a test case",
          "Name common test types"
        ],
        "steps": [
          {
            "title": "Anatomy of a test case",
            "text": "ID, title, steps, test data, expected result and actual result.",
            "code": "TC-01 Login with valid user\n1. Open login page\n2. Enter valid email and password\n3. Click Login\nExpected: dashboard opens"
          },
          {
            "title": "Types",
            "text": "Functional, regression, smoke, boundary and negative tests each answer a different question.",
            "code": null
          }
        ],
        "practice": "Write five test cases for a registration form, including two negative ones.",
        "quiz": {
          "q": "What is a negative test?",
          "options": [
            "Checks invalid input is rejected",
            "A slow test",
            "A test that fails the build",
            "A UI colour check"
          ],
          "answer": 0
        }
      }
    },
    {
      "id": 50,
      "course_id": 13,
      "position": 2,
      "title": "Bug reports and triage",
      "minutes": 30,
      "summary": "Report bugs clearly.",
      "content": {
        "objectives": [
          "Write a reproducible bug report",
          "Set severity and priority"
        ],
        "steps": [
          {
            "title": "A good report",
            "text": "Title, environment, steps to reproduce, expected vs actual result and a screenshot.",
            "code": null
          },
          {
            "title": "Severity vs priority",
            "text": "Severity is how bad the impact is; priority is how soon it should be fixed. A typo on the home page can be low severity but high priority.",
            "code": null
          }
        ],
        "practice": "Report a bug you found on any website.",
        "quiz": {
          "q": "Severity describes?",
          "options": [
            "How soon to fix",
            "How bad the impact is",
            "Who found it",
            "The browser"
          ],
          "answer": 1
        }
      }
    },
    {
      "id": 51,
      "course_id": 13,
      "position": 3,
      "title": "Regression and API checks",
      "minutes": 35,
      "summary": "Protect what already works.",
      "content": {
        "objectives": [
          "Plan a regression pass",
          "Check an API with curl"
        ],
        "steps": [
          {
            "title": "Regression testing",
            "text": "After every change, re-run key tests to be sure old features still work.",
            "code": null
          },
          {
            "title": "Quick API check",
            "text": "Verify the status code and response body.",
            "code": "curl -i https://example.com/api/users/1"
          }
        ],
        "practice": "List 10 regression checks for a login and dashboard flow.",
        "quiz": {
          "q": "When do you run regression tests?",
          "options": [
            "After changes",
            "Never",
            "Only at launch",
            "Before coding"
          ],
          "answer": 0
        }
      }
    },
    {
      "course_id": 7,
      "position": 4,
      "title": "Aggregation and GROUP BY",
      "minutes": 35,
      "summary": "Summarise rows with COUNT, SUM and AVG.",
      "content": {
        "objectives": [
          "Use aggregate functions",
          "Filter groups with HAVING"
        ],
        "steps": [
          {
            "title": "Aggregates",
            "text": "GROUP BY collapses rows into one row per group. WHERE filters rows before grouping; HAVING filters groups after.",
            "code": "SELECT user_id, COUNT(*) AS n, SUM(total) AS spent\nFROM orders\nGROUP BY user_id\nHAVING SUM(total) > 500;"
          }
        ],
        "practice": "Find the average order value per month.",
        "quiz": {
          "q": "Which clause filters groups?",
          "options": [
            "WHERE",
            "HAVING",
            "LIMIT",
            "JOIN"
          ],
          "answer": 1
        }
      },
      "id": 52
    },
    {
      "course_id": 7,
      "position": 5,
      "title": "Indexes, transactions and normalisation",
      "minutes": 40,
      "summary": "Make databases fast, safe and tidy.",
      "content": {
        "objectives": [
          "Explain indexes",
          "Use a transaction"
        ],
        "steps": [
          {
            "title": "Index",
            "text": "An index speeds up searches on a column but makes writes slightly slower.",
            "code": "CREATE INDEX idx_orders_user ON orders(user_id);"
          },
          {
            "title": "Transaction",
            "text": "A transaction is all-or-nothing (atomicity).",
            "code": "START TRANSACTION;\nUPDATE accounts SET bal = bal - 100 WHERE id = 1;\nUPDATE accounts SET bal = bal + 100 WHERE id = 2;\nCOMMIT;   -- or ROLLBACK;"
          }
        ],
        "practice": "Normalise a table that stores a customer's name in every order row.",
        "quiz": {
          "q": "What does ROLLBACK do?",
          "options": [
            "Saves changes",
            "Undoes the transaction",
            "Drops the table",
            "Creates an index"
          ],
          "answer": 1
        }
      },
      "id": 53
    },
    {
      "course_id": 8,
      "position": 2,
      "title": "Functions and arrays in C",
      "minutes": 35,
      "summary": "Split code into functions and store lists of values.",
      "content": {
        "objectives": [
          "Write a function",
          "Pass an array to a function"
        ],
        "steps": [
          {
            "title": "Functions",
            "text": "Declare the return type, name and parameters.",
            "code": "int sum(int a[], int n) {\n    int s = 0;\n    for (int i = 0; i < n; i++) s += a[i];\n    return s;\n}"
          },
          {
            "title": "Arrays",
            "text": "Arrays have a fixed size and start at index 0. C does not check bounds, so stay inside them.",
            "code": null
          }
        ],
        "practice": "Write a function that returns the largest value in an array.",
        "quiz": {
          "q": "Array indexes in C start at?",
          "options": [
            "1",
            "0",
            "-1",
            "Any number"
          ],
          "answer": 1
        }
      },
      "id": 54
    },
    {
      "course_id": 8,
      "position": 4,
      "title": "Strings and structs",
      "minutes": 35,
      "summary": "Work with text and group related data.",
      "content": {
        "objectives": [
          "Use char arrays as strings",
          "Define a struct"
        ],
        "steps": [
          {
            "title": "Strings",
            "text": "A C string is a char array that ends with '\\0'. Use functions from <string.h>.",
            "code": "char name[20] = \"Asha\";\nprintf(\"%zu\", strlen(name));   /* 4 */"
          },
          {
            "title": "Structs",
            "text": "A struct groups different types.",
            "code": "struct Student { char name[20]; int marks; };\nstruct Student s = {\"Asha\", 88};"
          }
        ],
        "practice": "Store three students in an array of structs and print the topper.",
        "quiz": {
          "q": "A C string ends with?",
          "options": [
            "'\\n'",
            "'\\0'",
            "a space",
            "EOF"
          ],
          "answer": 1
        }
      },
      "id": 55
    },
    {
      "course_id": 8,
      "position": 5,
      "title": "Dynamic memory and files",
      "minutes": 40,
      "summary": "Allocate memory at runtime and use files.",
      "content": {
        "objectives": [
          "Use malloc and free",
          "Read and write a file"
        ],
        "steps": [
          {
            "title": "malloc and free",
            "text": "Memory from malloc lives until you free it. Always check for NULL.",
            "code": "int *a = malloc(5 * sizeof(int));\nif (a == NULL) return 1;\n/* use a */\nfree(a);"
          },
          {
            "title": "Files",
            "text": "fopen returns a FILE pointer; close it with fclose.",
            "code": "FILE *f = fopen(\"data.txt\", \"w\");\nfprintf(f, \"Hello\\n\");\nfclose(f);"
          }
        ],
        "practice": "Read n numbers into malloc'd memory and save their sum to a file.",
        "quiz": {
          "q": "What must follow malloc when you are finished?",
          "options": [
            "free",
            "delete",
            "close",
            "return"
          ],
          "answer": 0
        }
      },
      "id": 56
    },
    {
      "course_id": 14,
      "position": 1,
      "title": "From C to C++",
      "minutes": 30,
      "summary": "Streams, references and namespaces.",
      "content": {
        "objectives": [
          "Use cin and cout",
          "Use references"
        ],
        "steps": [
          {
            "title": "Streams",
            "text": "C++ uses cout and cin from <iostream>.",
            "code": "#include <iostream>\nusing namespace std;\nint main() {\n    int n; cin >> n;\n    cout << n * 2 << endl;\n}"
          },
          {
            "title": "References",
            "text": "A reference is another name for a variable, so functions can change the caller's value without pointers.",
            "code": "void inc(int &x) { x++; }"
          }
        ],
        "practice": "Write swap(int&, int&).",
        "quiz": {
          "q": "A reference is?",
          "options": [
            "An alias for a variable",
            "A new copy",
            "A heap block",
            "A class"
          ],
          "answer": 0
        }
      },
      "id": 57
    },
    {
      "course_id": 14,
      "position": 3,
      "title": "Constructors, destructors and overloading",
      "minutes": 40,
      "summary": "Control object lifetime.",
      "content": {
        "objectives": [
          "Write constructors",
          "Write a destructor"
        ],
        "steps": [
          {
            "title": "Constructor and destructor",
            "text": "The constructor runs on creation, the destructor on destruction.",
            "code": "class Buf {\n  int *d;\npublic:\n  Buf(int n) : d(new int[n]) {}\n  ~Buf() { delete[] d; }\n};"
          },
          {
            "title": "Overloading",
            "text": "Same function name, different parameters.",
            "code": "int add(int a, int b);\ndouble add(double a, double b);"
          }
        ],
        "practice": "Add a copy constructor to Buf.",
        "quiz": {
          "q": "Destructor syntax is?",
          "options": [
            "~ClassName()",
            "ClassName~()",
            "delete()",
            "end()"
          ],
          "answer": 0
        }
      },
      "id": 58
    },
    {
      "course_id": 14,
      "position": 4,
      "title": "Inheritance and virtual functions",
      "minutes": 40,
      "summary": "Reuse code and enable polymorphism.",
      "content": {
        "objectives": [
          "Derive a class",
          "Use virtual"
        ],
        "steps": [
          {
            "title": "Inheritance",
            "text": "A derived class extends a base class.",
            "code": "class Shape { public: virtual double area() const = 0; };\nclass Circle : public Shape {\n  double r;\npublic:\n  Circle(double r) : r(r) {}\n  double area() const override { return 3.14159 * r * r; }\n};"
          },
          {
            "title": "Why virtual",
            "text": "virtual makes the call go to the derived version at runtime.",
            "code": null
          }
        ],
        "practice": "Add Rectangle and print areas through Shape pointers.",
        "quiz": {
          "q": "Which keyword enables runtime polymorphism?",
          "options": [
            "static",
            "virtual",
            "const",
            "friend"
          ],
          "answer": 1
        }
      },
      "id": 59
    },
    {
      "course_id": 14,
      "position": 5,
      "title": "The STL: vector, map and algorithms",
      "minutes": 40,
      "summary": "Use ready-made containers.",
      "content": {
        "objectives": [
          "Use vector and map",
          "Sort with std::sort"
        ],
        "steps": [
          {
            "title": "Containers",
            "text": "vector is a dynamic array; map stores sorted key-value pairs.",
            "code": "vector<int> v = {3, 1, 2};\nsort(v.begin(), v.end());\nmap<string,int> m;\nm[\"a\"] = 1;"
          },
          {
            "title": "Why STL",
            "text": "It is tested and fast; prefer it over hand-written containers.",
            "code": null
          }
        ],
        "practice": "Count word frequencies with a map.",
        "quiz": {
          "q": "Which container is a dynamic array?",
          "options": [
            "map",
            "vector",
            "set",
            "pair"
          ],
          "answer": 1
        }
      },
      "id": 60
    },
    {
      "course_id": 9,
      "position": 4,
      "title": "Collections and generics",
      "minutes": 40,
      "summary": "Store data with ArrayList and HashMap.",
      "content": {
        "objectives": [
          "Use ArrayList",
          "Use HashMap"
        ],
        "steps": [
          {
            "title": "ArrayList",
            "text": "A resizable list with a type parameter (generics).",
            "code": "List<String> names = new ArrayList<>();\nnames.add(\"Asha\");\nfor (String n : names) System.out.println(n);"
          },
          {
            "title": "HashMap",
            "text": "Key-value storage with fast lookup.",
            "code": "Map<String,Integer> m = new HashMap<>();\nm.put(\"Asha\", 90);\nSystem.out.println(m.get(\"Asha\"));"
          }
        ],
        "practice": "Store five students and marks in a HashMap and print the average.",
        "quiz": {
          "q": "Which collection stores key-value pairs?",
          "options": [
            "ArrayList",
            "HashMap",
            "HashSet",
            "Stack"
          ],
          "answer": 1
        }
      },
      "id": 61
    },
    {
      "course_id": 9,
      "position": 5,
      "title": "Strings, packages and a mini project",
      "minutes": 45,
      "summary": "Organise code and build a small app.",
      "content": {
        "objectives": [
          "Use String methods",
          "Organise code into packages"
        ],
        "steps": [
          {
            "title": "Strings",
            "text": "Strings are immutable; methods return new strings.",
            "code": "String s = \"  Java  \";\nSystem.out.println(s.trim().toUpperCase());"
          },
          {
            "title": "Mini project",
            "text": "Build a console bank account app with classes, an interface and exception handling, split into packages.",
            "code": null
          }
        ],
        "practice": "Finish the bank app and push it to GitHub.",
        "quiz": {
          "q": "Strings in Java are?",
          "options": [
            "Mutable",
            "Immutable",
            "Primitive",
            "Arrays of int"
          ],
          "answer": 1
        }
      },
      "id": 62
    },
    {
      "course_id": 10,
      "position": 4,
      "title": "Linked lists and recursion",
      "minutes": 40,
      "summary": "Chain nodes and solve problems recursively.",
      "content": {
        "objectives": [
          "Build a linked list",
          "Write a recursive function"
        ],
        "steps": [
          {
            "title": "Node",
            "text": "Each node stores data and a reference to the next node.",
            "code": "class Node:\n    def __init__(self, v):\n        self.v = v\n        self.next = None"
          },
          {
            "title": "Recursion",
            "text": "Every recursive function needs a base case.",
            "code": "def fact(n):\n    return 1 if n <= 1 else n * fact(n - 1)"
          }
        ],
        "practice": "Reverse a linked list.",
        "quiz": {
          "q": "Recursion must have a?",
          "options": [
            "Base case",
            "Global",
            "Loop",
            "Class"
          ],
          "answer": 0
        }
      },
      "id": 63
    },
    {
      "course_id": 10,
      "position": 5,
      "title": "Hash tables and trees",
      "minutes": 40,
      "summary": "Fast lookup and hierarchical data.",
      "content": {
        "objectives": [
          "Use dict as a hash table",
          "Explain a BST"
        ],
        "steps": [
          {
            "title": "Hash table",
            "text": "Python's dict gives average O(1) lookup.",
            "code": "seen = {}\nfor x in [3, 5, 3]:\n    seen[x] = seen.get(x, 0) + 1"
          },
          {
            "title": "Binary search tree",
            "text": "Smaller values go left, larger go right, so search is O(log n) on a balanced tree.",
            "code": null
          }
        ],
        "practice": "Insert 7 numbers into a BST and print them in order.",
        "quiz": {
          "q": "In a BST the left child is?",
          "options": [
            "Smaller",
            "Larger",
            "Equal",
            "Random"
          ],
          "answer": 0
        }
      },
      "id": 64
    },
    {
      "course_id": 11,
      "position": 4,
      "title": "Merging data and dates",
      "minutes": 35,
      "summary": "Combine tables and work with time series.",
      "content": {
        "objectives": [
          "Merge two DataFrames",
          "Parse dates"
        ],
        "steps": [
          {
            "title": "merge",
            "text": "Join two tables on a key column.",
            "code": "m = pd.merge(prices, info, on='symbol', how='left')"
          },
          {
            "title": "Dates",
            "text": "Convert text to datetime and set it as the index.",
            "code": "df['date'] = pd.to_datetime(df['date'])\ndf = df.set_index('date')\nmonthly = df['close'].resample('M').last()"
          }
        ],
        "practice": "Resample daily prices to weekly.",
        "quiz": {
          "q": "Which function combines tables on a key?",
          "options": [
            "merge",
            "stack",
            "split",
            "sum"
          ],
          "answer": 0
        }
      },
      "id": 65
    },
    {
      "course_id": 11,
      "position": 5,
      "title": "Returns, volatility and Sharpe ratio",
      "minutes": 40,
      "summary": "Measure performance like a stock dashboard.",
      "content": {
        "objectives": [
          "Compute returns",
          "Compute volatility and Sharpe"
        ],
        "steps": [
          {
            "title": "Returns",
            "text": "pct_change gives daily returns.",
            "code": "r = df['close'].pct_change().dropna()"
          },
          {
            "title": "Risk",
            "text": "Annualise with 252 trading days. This simple Sharpe assumes a zero risk-free rate.",
            "code": "vol = r.std() * 252 ** 0.5\nsharpe = (r.mean() * 252) / vol"
          }
        ],
        "practice": "Compare volatility of two stocks in a Plotly bar chart.",
        "quiz": {
          "q": "Annualised volatility multiplies daily std by?",
          "options": [
            "sqrt(252)",
            "252",
            "12",
            "365"
          ],
          "answer": 0
        }
      },
      "id": 66
    },
    {
      "course_id": 12,
      "position": 4,
      "title": "Ports, protocols and services",
      "minutes": 35,
      "summary": "Know what runs where.",
      "content": {
        "objectives": [
          "Name common ports",
          "Explain HTTP vs HTTPS"
        ],
        "steps": [
          {
            "title": "Common ports",
            "text": "HTTP 80, HTTPS 443, SSH 22, FTP 21, SMTP 25, DNS 53.",
            "code": null
          },
          {
            "title": "HTTPS",
            "text": "HTTPS is HTTP over TLS, so traffic is encrypted.",
            "code": "curl -I https://example.com"
          }
        ],
        "practice": "Use netstat or ss to list open ports on your PC.",
        "quiz": {
          "q": "Default HTTPS port?",
          "options": [
            "80",
            "443",
            "22",
            "25"
          ],
          "answer": 1
        }
      },
      "id": 67
    },
    {
      "course_id": 12,
      "position": 5,
      "title": "Routers, Wi-Fi and securing a network",
      "minutes": 35,
      "summary": "Set up and protect a small network.",
      "content": {
        "objectives": [
          "Explain what a router does",
          "Apply basic security"
        ],
        "steps": [
          {
            "title": "Router",
            "text": "A router forwards packets between networks, and your home router also runs DHCP and NAT.",
            "code": null
          },
          {
            "title": "Basic security",
            "text": "Use WPA2/WPA3, change default admin passwords, update firmware and disable WPS.",
            "code": null
          }
        ],
        "practice": "Write a 6-step checklist to secure a home Wi-Fi router.",
        "quiz": {
          "q": "Which Wi-Fi security is better?",
          "options": [
            "WEP",
            "WPA3",
            "Open",
            "None"
          ],
          "answer": 1
        }
      },
      "id": 68
    },
    {
      "course_id": 13,
      "position": 4,
      "title": "Exploratory and boundary testing",
      "minutes": 30,
      "summary": "Find bugs that scripts miss.",
      "content": {
        "objectives": [
          "Apply boundary value analysis",
          "Run an exploratory session"
        ],
        "steps": [
          {
            "title": "Boundary values",
            "text": "Bugs hide at edges. For ages 18 to 60 test 17, 18, 60 and 61.",
            "code": null
          },
          {
            "title": "Exploratory testing",
            "text": "Time-box a session, take notes and follow your curiosity.",
            "code": null
          }
        ],
        "practice": "Design boundary tests for a password length rule of 8 to 20.",
        "quiz": {
          "q": "For a range 18 to 60, which is a boundary value?",
          "options": [
            "17",
            "35",
            "42",
            "50"
          ],
          "answer": 0
        }
      },
      "id": 69
    },
    {
      "course_id": 13,
      "position": 5,
      "title": "Test reports and working in Agile",
      "minutes": 30,
      "summary": "Communicate results with a team.",
      "content": {
        "objectives": [
          "Write a test summary",
          "Explain a sprint"
        ],
        "steps": [
          {
            "title": "Test summary",
            "text": "Report what was tested, pass/fail counts, open bugs and risks.",
            "code": null
          },
          {
            "title": "Agile",
            "text": "Work happens in short sprints; testers join planning, reviews and retrospectives.",
            "code": null
          }
        ],
        "practice": "Write a one-page test summary for any website.",
        "quiz": {
          "q": "A test summary should include?",
          "options": [
            "Pass/fail counts and open bugs",
            "Only the logo",
            "Nothing",
            "Only code"
          ],
          "answer": 0
        }
      },
      "id": 70
    }
  ],
  "admin": {
    "uname": "Site Admin",
    "uemail": "admin@codecrack.test",
    "upwd": "sha256$cc-seed-admin-1$6e76c9a89199dd0798c592ca044634f4764830bfc248168e8cfa31e784fa76b8",
    "mob": "9000000000",
    "role": "admin"
  },
  "finals": {
    "1": [
      {
        "q": "Which tag holds the visible page content?",
        "options": [
          "<title>",
          "<head>",
          "<body>",
          "<meta>"
        ],
        "answer": 2
      },
      {
        "q": "Which element is semantic for site navigation?",
        "options": [
          "<div>",
          "<span>",
          "<b>",
          "<nav>"
        ],
        "answer": 3
      },
      {
        "q": "Which attribute gives an image text for screen readers?",
        "options": [
          "src",
          "alt",
          "rel",
          "href"
        ],
        "answer": 1
      },
      {
        "q": "What sits outside the border in the box model?",
        "options": [
          "Outline text",
          "Content",
          "Margin",
          "Padding"
        ],
        "answer": 2
      },
      {
        "q": "Which declaration creates a flex container?",
        "options": [
          "position: flex",
          "display: flex",
          "flex: container",
          "layout: flex"
        ],
        "answer": 1
      },
      {
        "q": "Which unit is relative to the root font size?",
        "options": [
          "pt",
          "cm",
          "rem",
          "px"
        ],
        "answer": 2
      },
      {
        "q": "Which property defines grid columns?",
        "options": [
          "grid-cols",
          "flex-columns",
          "column-grid",
          "grid-template-columns"
        ],
        "answer": 3
      },
      {
        "q": "Which meta tag makes a page mobile-friendly?",
        "options": [
          "author",
          "viewport",
          "robots",
          "charset"
        ],
        "answer": 1
      },
      {
        "q": "Which selector targets class card?",
        "options": [
          "#card",
          "card",
          ".card",
          "*card"
        ],
        "answer": 2
      },
      {
        "q": "Which query targets screens up to 600px wide?",
        "options": [
          "@screen 600",
          "@mobile 600",
          "@if width<600",
          "@media (max-width: 600px)"
        ],
        "answer": 3
      }
    ],
    "2": [
      {
        "q": "Which keyword declares a reassignable block-scoped variable?",
        "options": [
          "final",
          "let",
          "const",
          "static"
        ],
        "answer": 1
      },
      {
        "q": "What does typeof \"5\" return?",
        "options": [
          "object",
          "number",
          "undefined",
          "string"
        ],
        "answer": 3
      },
      {
        "q": "Which operator compares value and type?",
        "options": [
          "!=",
          "=",
          "===",
          "=="
        ],
        "answer": 2
      },
      {
        "q": "Which method adds an item to the end of an array?",
        "options": [
          "pop",
          "slice",
          "push",
          "shift"
        ],
        "answer": 2
      },
      {
        "q": "Which method builds a new array by transforming each item?",
        "options": [
          "forEach",
          "find",
          "filter",
          "map"
        ],
        "answer": 3
      },
      {
        "q": "How do you select an element by id?",
        "options": [
          "document.getElementById()",
          "document.id()",
          "window.find()",
          "dom.get()"
        ],
        "answer": 0
      },
      {
        "q": "Which method attaches an event handler?",
        "options": [
          "addEventListener",
          "listen()",
          "attachClick",
          "onEvent()"
        ],
        "answer": 0
      },
      {
        "q": "fetch() returns a?",
        "options": [
          "Number",
          "Promise",
          "String",
          "Array"
        ],
        "answer": 1
      },
      {
        "q": "JSON.parse does what?",
        "options": [
          "Deletes a key",
          "Turns JSON text into an object",
          "Sends a request",
          "Turns an object into text"
        ],
        "answer": 1
      },
      {
        "q": "Which is a valid arrow function?",
        "options": [
          "=> (a, b)",
          "function => a + b",
          "a, b -> a + b",
          "(a, b) => a + b"
        ],
        "answer": 3
      }
    ],
    "3": [
      {
        "q": "Which function hashes a password securely in PHP?",
        "options": [
          "password_hash()",
          "crc32()",
          "md5()",
          "strrev()"
        ],
        "answer": 0
      },
      {
        "q": "What do prepared statements prevent?",
        "options": [
          "Slow pages",
          "SQL injection",
          "CSS errors",
          "Missing files"
        ],
        "answer": 1
      },
      {
        "q": "Which superglobal holds submitted POST data?",
        "options": [
          "$_SERVER only",
          "$_GET",
          "$_ENV",
          "$_POST"
        ],
        "answer": 3
      },
      {
        "q": "Which function starts a session?",
        "options": [
          "session_begin()",
          "session_start()",
          "new_session()",
          "start_session()"
        ],
        "answer": 1
      },
      {
        "q": "What does a CSRF token protect against?",
        "options": [
          "Broken images",
          "Forged form submissions",
          "Slow queries",
          "Weak fonts"
        ],
        "answer": 1
      },
      {
        "q": "Which function escapes output against XSS?",
        "options": [
          "nl2br()",
          "trim()",
          "strlen()",
          "htmlspecialchars()"
        ],
        "answer": 3
      },
      {
        "q": "The R in CRUD stands for?",
        "options": [
          "Read",
          "Remove",
          "Render",
          "Reset"
        ],
        "answer": 0
      },
      {
        "q": "Which function checks a password against its hash?",
        "options": [
          "password_verify()",
          "check_pass()",
          "verify_hash()",
          "compare_text()"
        ],
        "answer": 0
      },
      {
        "q": "Role-based access control means?",
        "options": [
          "Passwords expire",
          "Everyone is admin",
          "Pages are cached",
          "Permissions depend on the user's role"
        ],
        "answer": 3
      },
      {
        "q": "Which SQL statement changes existing rows?",
        "options": [
          "INSERT",
          "UPDATE",
          "SELECT",
          "CREATE"
        ],
        "answer": 1
      }
    ],
    "4": [
      {
        "q": "Which function prints output in Python?",
        "options": [
          "out()",
          "echo()",
          "write()",
          "print()"
        ],
        "answer": 3
      },
      {
        "q": "Which type is immutable?",
        "options": [
          "tuple",
          "dict",
          "list",
          "set"
        ],
        "answer": 0
      },
      {
        "q": "How do you define a function?",
        "options": [
          "func f{}",
          "function f():",
          "def f():",
          "fun f():"
        ],
        "answer": 2
      },
      {
        "q": "Which keyword imports a module?",
        "options": [
          "include",
          "use",
          "import",
          "require"
        ],
        "answer": 2
      },
      {
        "q": "What does len([1, 2, 3]) return?",
        "options": [
          "2",
          "4",
          "3",
          "Error"
        ],
        "answer": 2
      },
      {
        "q": "Which library is common for HTTP requests?",
        "options": [
          "netcall",
          "httpdo",
          "requests",
          "urlfetch"
        ],
        "answer": 2
      },
      {
        "q": "Which module reads and writes JSON?",
        "options": [
          "json",
          "csvjson",
          "jsn",
          "data"
        ],
        "answer": 0
      },
      {
        "q": "Which statement opens a file and closes it automatically?",
        "options": [
          "file.run",
          "open_all",
          "read.file",
          "with open()"
        ],
        "answer": 3
      },
      {
        "q": "What does range(3) produce?",
        "options": [
          "0, 1, 2",
          "1, 2, 3",
          "0, 1, 2, 3",
          "3"
        ],
        "answer": 0
      },
      {
        "q": "What defines a code block in Python?",
        "options": [
          "Indentation",
          "Semicolons",
          "Tags",
          "Braces"
        ],
        "answer": 0
      }
    ],
    "5": [
      {
        "q": "JSX is?",
        "options": [
          "HTML-like syntax inside JavaScript",
          "A CSS tool",
          "A database",
          "A server"
        ],
        "answer": 0
      },
      {
        "q": "Which hook stores component state?",
        "options": [
          "useData",
          "useRoute",
          "useState",
          "useEffect"
        ],
        "answer": 2
      },
      {
        "q": "Props are?",
        "options": [
          "Routes",
          "CSS rules",
          "Inputs passed into a component",
          "Local state"
        ],
        "answer": 2
      },
      {
        "q": "Which hook runs side effects such as fetching?",
        "options": [
          "useId",
          "useMemo only",
          "useEffect",
          "useState"
        ],
        "answer": 2
      },
      {
        "q": "Why give list items a key?",
        "options": [
          "Help React track items",
          "Sort them",
          "Hide them",
          "Style them"
        ],
        "answer": 0
      },
      {
        "q": "Component names must start with?",
        "options": [
          "A number",
          "A lowercase letter",
          "An underscore",
          "An uppercase letter"
        ],
        "answer": 3
      },
      {
        "q": "How do you update state?",
        "options": [
          "Call the setter function",
          "Mutate it directly",
          "Edit props",
          "Reload the page"
        ],
        "answer": 0
      },
      {
        "q": "Which library is common for routing?",
        "options": [
          "Axios",
          "React Router",
          "Router.css",
          "React Paths"
        ],
        "answer": 1
      },
      {
        "q": "A controlled input gets its value from?",
        "options": [
          "React state",
          "The DOM only",
          "CSS",
          "The server"
        ],
        "answer": 0
      },
      {
        "q": "Which command builds a production bundle?",
        "options": [
          "npm run build",
          "npm test",
          "npm init",
          "npm cache"
        ],
        "answer": 0
      }
    ],
    "6": [
      {
        "q": "Which command records staged changes?",
        "options": [
          "git fetch",
          "git add",
          "git push",
          "git commit"
        ],
        "answer": 3
      },
      {
        "q": "Which command shows the working tree status?",
        "options": [
          "git state",
          "git info",
          "git look",
          "git status"
        ],
        "answer": 3
      },
      {
        "q": "Which command creates a new branch?",
        "options": [
          "git fork name",
          "git branch name",
          "git split",
          "git new name"
        ],
        "answer": 1
      },
      {
        "q": "Which command combines branches?",
        "options": [
          "git glue",
          "git unite",
          "git join",
          "git merge"
        ],
        "answer": 3
      },
      {
        "q": "A merge conflict happens when?",
        "options": [
          "The internet is off",
          "A branch name repeats",
          "A file is empty",
          "The same lines are changed differently"
        ],
        "answer": 3
      },
      {
        "q": "Which command uploads commits to a remote?",
        "options": [
          "git clone",
          "git init",
          "git pull",
          "git push"
        ],
        "answer": 3
      },
      {
        "q": "A pull request is?",
        "options": [
          "A branch delete",
          "A download",
          "A backup",
          "A request to review and merge changes"
        ],
        "answer": 3
      },
      {
        "q": "Which command copies a remote repository?",
        "options": [
          "git clone",
          "git fetchall",
          "git get",
          "git copy"
        ],
        "answer": 0
      },
      {
        "q": "What does .gitignore do?",
        "options": [
          "Lists files Git should not track",
          "Deletes files",
          "Locks the repo",
          "Hides branches"
        ],
        "answer": 0
      },
      {
        "q": "Which helps a GitHub profile most?",
        "options": [
          "An empty profile",
          "Only emojis",
          "Clear README files and pinned projects",
          "Shared passwords"
        ],
        "answer": 2
      }
    ],
    "7": [
      {
        "q": "Which constraint uniquely identifies each row?",
        "options": [
          "PRIMARY KEY",
          "CHECK only",
          "FOREIGN KEY",
          "DEFAULT"
        ],
        "answer": 0
      },
      {
        "q": "Which join returns only matching rows?",
        "options": [
          "CROSS JOIN",
          "INNER JOIN",
          "LEFT JOIN",
          "None"
        ],
        "answer": 1
      },
      {
        "q": "Which clause filters groups after GROUP BY?",
        "options": [
          "LIMIT",
          "ORDER BY",
          "HAVING",
          "WHERE"
        ],
        "answer": 2
      },
      {
        "q": "COUNT(*) returns?",
        "options": [
          "A maximum",
          "The number of rows",
          "A sum",
          "An average"
        ],
        "answer": 1
      },
      {
        "q": "CTE stands for?",
        "options": [
          "Cross Table Event",
          "Column Type Entry",
          "Core Table Engine",
          "Common Table Expression"
        ],
        "answer": 3
      },
      {
        "q": "Which function ranks rows with ties sharing a rank?",
        "options": [
          "ROWID",
          "RANK()",
          "RANDOM()",
          "ROUND()"
        ],
        "answer": 1
      },
      {
        "q": "An index mainly improves?",
        "options": [
          "Disk colour",
          "Search speed",
          "Join syntax",
          "Password strength"
        ],
        "answer": 1
      },
      {
        "q": "The A in ACID stands for?",
        "options": [
          "Atomicity",
          "Accuracy",
          "Archive",
          "Access"
        ],
        "answer": 0
      },
      {
        "q": "Normalisation aims to?",
        "options": [
          "Delete tables",
          "Reduce duplicate data",
          "Speed up CSS",
          "Add duplicates"
        ],
        "answer": 1
      },
      {
        "q": "Which statement undoes a transaction?",
        "options": [
          "COMMIT",
          "ROLLBACK",
          "GRANT",
          "DROP"
        ],
        "answer": 1
      }
    ],
    "8": [
      {
        "q": "Which header provides printf?",
        "options": [
          "<string.h>",
          "<math.h>",
          "<stdio.h>",
          "<stdlib.h>"
        ],
        "answer": 2
      },
      {
        "q": "Which specifier prints an int?",
        "options": [
          "%s",
          "%c",
          "%d",
          "%f"
        ],
        "answer": 2
      },
      {
        "q": "Array indexes in C start at?",
        "options": [
          "1",
          "0",
          "2",
          "-1"
        ],
        "answer": 1
      },
      {
        "q": "What does the & operator give?",
        "options": [
          "A type",
          "A size",
          "A value",
          "An address"
        ],
        "answer": 3
      },
      {
        "q": "What does *p do for a pointer p?",
        "options": [
          "Declares a macro",
          "Frees it",
          "Dereferences it",
          "Copies an array"
        ],
        "answer": 2
      },
      {
        "q": "A C string ends with?",
        "options": [
          "'\\0'",
          "'\\n'",
          "A space",
          "EOF"
        ],
        "answer": 0
      },
      {
        "q": "Which function allocates heap memory?",
        "options": [
          "alloc_new",
          "heap",
          "malloc",
          "new"
        ],
        "answer": 2
      },
      {
        "q": "What must follow malloc when you are done?",
        "options": [
          "close",
          "delete",
          "release_all",
          "free"
        ],
        "answer": 3
      },
      {
        "q": "A struct is used to?",
        "options": [
          "Import files",
          "Group related variables",
          "Compile code",
          "Loop"
        ],
        "answer": 1
      },
      {
        "q": "Which function opens a file?",
        "options": [
          "open_file",
          "fopen",
          "fload",
          "fstart"
        ],
        "answer": 1
      }
    ],
    "9": [
      {
        "q": "What is the entry-point method name in Java?",
        "options": [
          "main",
          "start",
          "run",
          "init"
        ],
        "answer": 0
      },
      {
        "q": "Which keyword inherits from a class?",
        "options": [
          "implements",
          "super only",
          "inherits",
          "extends"
        ],
        "answer": 3
      },
      {
        "q": "An interface can declare?",
        "options": [
          "Only fields",
          "Method signatures",
          "Only main",
          "Nothing"
        ],
        "answer": 1
      },
      {
        "q": "Which structure handles errors?",
        "options": [
          "switch",
          "do-while",
          "try-catch",
          "goto"
        ],
        "answer": 2
      },
      {
        "q": "Which collection stores key-value pairs?",
        "options": [
          "Stack",
          "ArrayList",
          "HashMap",
          "HashSet"
        ],
        "answer": 2
      },
      {
        "q": "Which keyword prevents a class being extended?",
        "options": [
          "abstract",
          "final",
          "static",
          "private"
        ],
        "answer": 1
      },
      {
        "q": "Method overloading means?",
        "options": [
          "Two classes",
          "Deleting methods",
          "Same name, different parameters",
          "Same signature in a child"
        ],
        "answer": 2
      },
      {
        "q": "Which access modifier is most restrictive?",
        "options": [
          "protected",
          "public",
          "default",
          "private"
        ],
        "answer": 3
      },
      {
        "q": "Strings in Java are?",
        "options": [
          "Immutable",
          "Int arrays",
          "Primitive",
          "Mutable"
        ],
        "answer": 0
      },
      {
        "q": "Which OOP pillar hides internal state?",
        "options": [
          "Polymorphism",
          "Iteration",
          "Encapsulation",
          "Recursion"
        ],
        "answer": 2
      }
    ],
    "10": [
      {
        "q": "Binary search time complexity?",
        "options": [
          "O(n)",
          "O(n^2)",
          "O(1)",
          "O(log n)"
        ],
        "answer": 3
      },
      {
        "q": "A stack is?",
        "options": [
          "Sorted",
          "LIFO",
          "Random",
          "FIFO"
        ],
        "answer": 1
      },
      {
        "q": "A queue is?",
        "options": [
          "A tree",
          "A graph",
          "FIFO",
          "LIFO"
        ],
        "answer": 2
      },
      {
        "q": "Bubble sort worst case?",
        "options": [
          "O(log n)",
          "O(n^2)",
          "O(1)",
          "O(n)"
        ],
        "answer": 1
      },
      {
        "q": "Hash table average lookup?",
        "options": [
          "O(1)",
          "O(n^2)",
          "O(n)",
          "O(n log n)"
        ],
        "answer": 0
      },
      {
        "q": "A linked list node holds?",
        "options": [
          "Only an index",
          "A hash",
          "Data and a reference to the next node",
          "Only data"
        ],
        "answer": 2
      },
      {
        "q": "Every recursive function needs a?",
        "options": [
          "Base case",
          "Global variable",
          "Loop",
          "Class"
        ],
        "answer": 0
      },
      {
        "q": "In a BST the left child is?",
        "options": [
          "Random",
          "Smaller than the parent",
          "Always equal",
          "Larger"
        ],
        "answer": 1
      },
      {
        "q": "Which is O(1)?",
        "options": [
          "Bubble sort",
          "Merge sort",
          "Linear search",
          "Array index access"
        ],
        "answer": 3
      },
      {
        "q": "Which sort is divide and conquer?",
        "options": [
          "Bubble sort",
          "Insertion sort",
          "Selection sort",
          "Merge sort"
        ],
        "answer": 3
      }
    ],
    "11": [
      {
        "q": "Which library provides DataFrames?",
        "options": [
          "flask",
          "pandas",
          "turtle",
          "requests"
        ],
        "answer": 1
      },
      {
        "q": "Which function loads a CSV?",
        "options": [
          "pd.open_csv",
          "pd.csv_in",
          "pd.load",
          "pd.read_csv"
        ],
        "answer": 3
      },
      {
        "q": "Which method drops rows with missing values?",
        "options": [
          "clean()",
          "nulls()",
          "remove()",
          "dropna()"
        ],
        "answer": 3
      },
      {
        "q": "Which method summarises per category?",
        "options": [
          "splitall()",
          "fuse()",
          "groupby()",
          "sortby()"
        ],
        "answer": 2
      },
      {
        "q": "pct_change() computes?",
        "options": [
          "Percent missing",
          "Percentile",
          "Pivot",
          "Percent change"
        ],
        "answer": 3
      },
      {
        "q": "rolling(20).mean() gives?",
        "options": [
          "A total",
          "A median",
          "A count",
          "A 20-period moving average"
        ],
        "answer": 3
      },
      {
        "q": "Which function combines tables on a key?",
        "options": [
          "stack",
          "merge",
          "sum",
          "split"
        ],
        "answer": 1
      },
      {
        "q": "Which call draws a line chart in Plotly Express?",
        "options": [
          "px.line",
          "px.plot_line",
          "px.draw",
          "px.path"
        ],
        "answer": 0
      },
      {
        "q": "df.describe() shows?",
        "options": [
          "Summary statistics",
          "File size",
          "A chart",
          "Column names only"
        ],
        "answer": 0
      },
      {
        "q": "Annualising daily volatility multiplies by?",
        "options": [
          "12",
          "sqrt(252)",
          "365",
          "252"
        ],
        "answer": 1
      }
    ],
    "12": [
      {
        "q": "DNS translates?",
        "options": [
          "Files to text",
          "IP to MAC only",
          "Names to IP addresses",
          "Ports to apps"
        ],
        "answer": 2
      },
      {
        "q": "DHCP does what?",
        "options": [
          "Routes mail",
          "Assigns IP addresses automatically",
          "Encrypts traffic",
          "Blocks ads"
        ],
        "answer": 1
      },
      {
        "q": "Which is a private IP range?",
        "options": [
          "1.1.1.1",
          "192.168.x.x",
          "203.0.113.1",
          "8.8.8.8"
        ],
        "answer": 1
      },
      {
        "q": "Default HTTPS port?",
        "options": [
          "443",
          "25",
          "21",
          "80"
        ],
        "answer": 0
      },
      {
        "q": "A LAN is?",
        "options": [
          "Wireless only",
          "A global network",
          "The cloud",
          "A local network"
        ],
        "answer": 3
      },
      {
        "q": "Which command tests connectivity?",
        "options": [
          "dirx",
          "ping",
          "mount",
          "cook"
        ],
        "answer": 1
      },
      {
        "q": "Which device forwards packets between networks?",
        "options": [
          "Monitor",
          "Keyboard",
          "Router",
          "Speaker"
        ],
        "answer": 2
      },
      {
        "q": "What is the first troubleshooting step?",
        "options": [
          "Replace parts",
          "Identify the problem",
          "Reinstall the OS",
          "Ignore it"
        ],
        "answer": 1
      },
      {
        "q": "TCP provides?",
        "options": [
          "Only power",
          "Screen output",
          "Reliable delivery",
          "Only names"
        ],
        "answer": 2
      },
      {
        "q": "A subnet mask separates?",
        "options": [
          "Network and host parts",
          "Files",
          "Passwords",
          "Colours"
        ],
        "answer": 0
      }
    ],
    "13": [
      {
        "q": "A test case includes?",
        "options": [
          "Steps and an expected result",
          "Only a logo",
          "Only a budget",
          "Only code"
        ],
        "answer": 0
      },
      {
        "q": "Regression testing checks that?",
        "options": [
          "Docs exist",
          "Only the new UI works",
          "Fans spin",
          "Old features still work"
        ],
        "answer": 3
      },
      {
        "q": "Which is a boundary value for ages 18 to 60?",
        "options": [
          "50",
          "42",
          "35",
          "17"
        ],
        "answer": 3
      },
      {
        "q": "Severity means?",
        "options": [
          "The order of fixing",
          "The impact of a bug",
          "Who found it",
          "Which browser"
        ],
        "answer": 1
      },
      {
        "q": "A good bug report contains?",
        "options": [
          "Steps to reproduce",
          "A guess only",
          "Blame",
          "Nothing"
        ],
        "answer": 0
      },
      {
        "q": "A smoke test is?",
        "options": [
          "A fire drill",
          "A load test",
          "A code review",
          "A quick check of core functions"
        ],
        "answer": 3
      },
      {
        "q": "Negative testing uses?",
        "options": [
          "No input",
          "Only valid input",
          "Only the mouse",
          "Invalid input"
        ],
        "answer": 3
      },
      {
        "q": "Which HTTP status means success?",
        "options": [
          "404",
          "301",
          "200",
          "500"
        ],
        "answer": 2
      },
      {
        "q": "Exploratory testing is?",
        "options": [
          "Production only",
          "Automated only",
          "Unscripted learning and testing",
          "Skipped"
        ],
        "answer": 2
      },
      {
        "q": "What is the first state in a bug lifecycle?",
        "options": [
          "Deferred",
          "New",
          "Closed",
          "Verified"
        ],
        "answer": 1
      }
    ],
    "14": [
      {
        "q": "Which object prints to the console in C++?",
        "options": [
          "std::cout",
          "print",
          "echo",
          "System.out"
        ],
        "answer": 0
      },
      {
        "q": "A reference is?",
        "options": [
          "A class",
          "A loop",
          "A heap pointer",
          "An alias for a variable"
        ],
        "answer": 3
      },
      {
        "q": "A constructor runs when?",
        "options": [
          "The program ends",
          "An object is created",
          "A file closes",
          "An object is printed"
        ],
        "answer": 1
      },
      {
        "q": "Which keyword allows overriding in derived classes?",
        "options": [
          "static",
          "friend",
          "virtual",
          "const"
        ],
        "answer": 2
      },
      {
        "q": "Which STL container is a dynamic array?",
        "options": [
          "map",
          "pair",
          "vector",
          "set"
        ],
        "answer": 2
      },
      {
        "q": "Which STL container stores key-value pairs?",
        "options": [
          "queue",
          "string",
          "vector",
          "map"
        ],
        "answer": 3
      },
      {
        "q": "private members are accessible?",
        "options": [
          "Only in main",
          "Everywhere",
          "Only inside the class",
          "Only in derived classes"
        ],
        "answer": 2
      },
      {
        "q": "Destructor name format?",
        "options": [
          "delete",
          "~ClassName",
          "ClassName~",
          "end"
        ],
        "answer": 1
      },
      {
        "q": "Memory from new is released with?",
        "options": [
          "free",
          "drop",
          "remove",
          "delete"
        ],
        "answer": 3
      },
      {
        "q": "Which header provides vector?",
        "options": [
          "<array.h>",
          "<vec>",
          "<list_all>",
          "<vector>"
        ],
        "answer": 3
      }
    ]
  }
}
CCJSON;

$seed = json_decode($dataJson, true, 512, JSON_THROW_ON_ERROR);
$db = pdo();

$db->beginTransaction();
try {
    $admin = $seed['admin'];
    $adminPassHash = password_hash('Admin@12345', PASSWORD_DEFAULT);
    $chkAdmin = $db->prepare('SELECT uid FROM users WHERE uemail = ?');
    $chkAdmin->execute([$admin['uemail']]);
    if (!$chkAdmin->fetch()) {
        $insAdmin = $db->prepare('INSERT INTO users (uname, uemail, upwd, mob, role) VALUES (?, ?, ?, ?, ?)');
        $insAdmin->execute([$admin['uname'], $admin['uemail'], $adminPassHash, $admin['mob'], $admin['role']]);
    }

    $courseStmt = $db->prepare(
        'INSERT INTO courses (id, title, level, duration, description, overview) VALUES (?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE title = VALUES(title), level = VALUES(level), duration = VALUES(duration), description = VALUES(description), overview = VALUES(overview)'
    );
    foreach ($seed['courses'] as $c) {
        $courseStmt->execute([
            (int)$c['id'],
            $c['title'],
            $c['level'],
            $c['duration'],
            $c['description'],
            $c['overview'],
        ]);
    }

    $lessonStmt = $db->prepare(
        'INSERT INTO lessons (id, course_id, position, title, minutes, summary, content_json) VALUES (?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE course_id = VALUES(course_id), position = VALUES(position), title = VALUES(title), minutes = VALUES(minutes), summary = VALUES(summary), content_json = VALUES(content_json)'
    );
    foreach ($seed['lessons'] as $l) {
        $lessonStmt->execute([
            (int)$l['id'],
            (int)$l['course_id'],
            (int)$l['position'],
            $l['title'],
            (int)$l['minutes'],
            $l['summary'],
            json_encode($l['content'] ?? [], JSON_UNESCAPED_UNICODE),
        ]);
    }

    $db->exec('DELETE FROM final_exams');
    $examStmt = $db->prepare(
        'INSERT INTO final_exams (course_id, q_index, question, options_json, answer_idx) VALUES (?, ?, ?, ?, ?)'
    );
    foreach ($seed['finals'] as $cidStr => $qs) {
        $cid = (int)$cidStr;
        foreach ($qs as $idx => $q) {
            $examStmt->execute([
                $cid,
                (int)$idx,
                $q['q'],
                json_encode($q['options'], JSON_UNESCAPED_UNICODE),
                (int)$q['answer'],
            ]);
        }
    }

    $db->commit();
    if (php_sapi_name() === 'cli') {
        echo "Seeded CodeCrack database successfully.\n";
    }
} catch (Throwable $ex) {
    if ($db->inTransaction()) $db->rollBack();
    throw $ex;
}
