import express from "express";
import cors from "cors";
import { AppDataSource } from "./data-source.js";
import apiRoutes from "./routes/api.route.js";
import { errorMiddleware } from "./errors/error.middleware.js"; // sesuaikan path-nya
import { logger } from "./app/logger.js";

const app = express();
app.use(cors());
app.use(express.json());

// Routes
app.use("/api", apiRoutes);

// WAJIB: Letakkan Error Middleware di sini (setelah routes)
app.use(errorMiddleware);

AppDataSource.initialize()
    .then(() => {
        logger.info("✅ Database Connected");
        app.listen(3000, () => logger.info("🚀 Server running on port 3000"));
    })
    .catch(err => logger.info(err));
