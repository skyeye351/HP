document.addEventListener("DOMContentLoaded", function () {
  const employmentType = document.querySelector('select[name="employment_type"]');
  const jobsheetBlock = document.getElementById("jobsheet-block");
  const jobsheetInput = document.getElementById("jobsheet");

  function toggleJobsheet() {
    if (employmentType.value === "中途の方") {
      jobsheetBlock.style.display = "block";
      jobsheetInput.required = true;
    } else {
      jobsheetBlock.style.display = "none";
      jobsheetInput.required = false;
    }
  }

  employmentType.addEventListener("change", toggleJobsheet);
  toggleJobsheet(); // 初期状態の確認
});
