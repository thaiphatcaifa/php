<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>input-profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h2>EnterProfile Information</h2>
        <div class="col-md-4">
            <form method="post" action="d03_profile_process.php">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" placeholder="Enter your name"
                        name="name"
                        value="tung bong bot" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Enter your email"
                        name="email"
                        value="tung.bong.bot@example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" placeholder="Enter your date of birth"
                        name="dob"
                        value="2011-04-15" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Place of Birth</label>
                    <select class="form-select" name="pob" required
                    >
                        <option value="">Select place of birth</option>
                        <option value="hanoi">Hanoi</option>
                        <option value="hcm" selected>Ho Chi Minh City</option>
                        <option value="danang">Da Nang</option>
                        <option value="cantho">Can Tho</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label> <br />
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="male" checked>
                        <label class="form-check-label">male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="female">
                        <label class="form-check-label">female</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="other">
                        <label class="form-check-label">other</label>
                    </div>
                </div>


                <div class="mb-3">
                    <label class="form-label">Hobbies</label> <br />

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobbies[]" value="game" checked>
                        <label class="form-check-label">game</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobbies[]" value="music">
                        <label class="form-check-label">music</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobbies[]" value="travel" checked>
                        <label class="form-check-label">travel</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger" name="btOK">Save Profile</button>
                <button type="reset" class="btn btn-info">Reset</button>
            </form>
        </div>
    </div>
</body>

</html>