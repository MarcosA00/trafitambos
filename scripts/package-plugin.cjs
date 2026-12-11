const { execFileSync } = require("node:child_process");
const { mkdirSync } = require("node:fs");
const path = require("node:path");

const root = path.resolve(__dirname, "..");
const ref = process.argv[2] || "HEAD";
const plugin = "wp-content/plugins/trafitambo-landing";
const git = (args) => execFileSync("git", args, { cwd: root, encoding: "utf8" }).trim();

try {
  const commit = git(["rev-parse", "--verify", "--end-of-options", `${ref}^{commit}`]);
  const output = path.resolve(root, process.argv[3] || "dist");
  mkdirSync(output, { recursive: true });
  const zip = path.join(output, `trafitambo-landing-${commit.slice(0, 12)}.zip`);

  git(["archive", "--format=zip", "--prefix=trafitambo-landing/", "-o", zip, `${commit}:${plugin}`]);
  console.log(zip);
} catch (error) {
  console.error(error.stderr?.trim() || error.message);
  process.exitCode = 1;
}
