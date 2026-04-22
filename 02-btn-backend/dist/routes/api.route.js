import { Router } from "express";
import { ProductController } from "../controllers/product.controller.js";
const router = Router();
router.get("/products", ProductController.getAll);
router.post("/products", ProductController.create);
router.put("/products/:id", ProductController.update);
router.delete("/products/:id", ProductController.delete);
export default router;
//# sourceMappingURL=api.route.js.map